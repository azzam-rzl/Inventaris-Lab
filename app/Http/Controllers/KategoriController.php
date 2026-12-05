<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class KategoriController extends Controller
{
    public function index(): View
    {
        $daftarKategori = Kategori::orderBy('nama')->paginate(10);

        return view('kategori.index', ['daftarKategori' => $daftarKategori]);
    }

    public function create(): View
    {
        return view('kategori.form', ['kategori' => null]);
    }

    public function store(Request $request): RedirectResponse
    {
        Kategori::create($this->validateKategori($request));

        return to_route('kategori.index')->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function edit(Kategori $kategori): View
    {
        return view('kategori.form', ['kategori' => $kategori]);
    }

    public function update(Request $request, Kategori $kategori): RedirectResponse
    {
        $kategori->update($this->validateKategori($request, $kategori));

        return to_route('kategori.index')->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(Kategori $kategori): RedirectResponse
    {
        try {
            $kategori->delete();
        } catch (QueryException $exception) {
            if ($kategori->barang()->exists()) {
                return to_route('kategori.index')->with('error', 'Pindahkan barang ke kategori lain sebelum menghapus kategori ini.');
            }

            throw $exception;
        }

        return to_route('kategori.index')->with('success', 'Kategori berhasil dihapus.');
    }

    private function validateKategori(Request $request, ?Kategori $kategori = null): array
    {
        return $request->validate([
            'nama' => ['required', 'string', 'max:100', Rule::unique(Kategori::class)->ignore($kategori?->id)],
            'deskripsi' => ['nullable', 'string', 'max:1000'],
        ]);
    }
}
