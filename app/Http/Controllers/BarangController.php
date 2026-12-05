<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Kategori;
use App\Models\Ruangan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BarangController extends Controller
{
    public function index(): View
    {
        $daftarBarang = Barang::with(['kategori', 'ruangan.penanggungJawab'])
            ->latest('id')
            ->paginate(10);

        return view('barang.index', ['daftarBarang' => $daftarBarang]);
    }

    public function create(): View
    {
        return $this->form();
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateBarang($request);
        Barang::create($data);

        return to_route('barang.index')->with('success', 'Barang berhasil ditambahkan.');
    }

    public function edit(Barang $barang): View
    {
        return $this->form($barang);
    }

    public function update(Request $request, Barang $barang): RedirectResponse
    {
        $data = $this->validateBarang($request, $barang);
        $barang->update($data);

        return to_route('barang.index')->with('success', 'Barang berhasil diperbarui.');
    }

    public function destroy(Barang $barang): RedirectResponse
    {
        $barang->delete();

        return to_route('barang.index')->with('success', 'Barang berhasil dihapus.');
    }

    private function form(?Barang $barang = null): View
    {
        return view('barang.form', [
            'barang' => $barang,
            'daftarKategori' => Kategori::orderBy('nama')->get(['id', 'nama']),
            'daftarRuangan' => Ruangan::orderBy('kode')->get(['id', 'kode', 'nama']),
            'daftarKondisi' => Barang::KONDISI,
        ]);
    }

    private function validateBarang(Request $request, ?Barang $barang = null): array
    {
        $kode = $request->input('kode');
        if (is_string($kode)) {
            $request->merge(['kode' => Str::upper($kode)]);
        }

        return $request->validate([
            'kode' => ['required', 'string', 'max:30', Rule::unique(Barang::class)->ignore($barang?->id)],
            'nama' => ['required', 'string', 'max:100'],
            'kategori_id' => ['required', 'integer', Rule::exists(Kategori::class, 'id')],
            'ruangan_id' => ['required', 'integer', Rule::exists(Ruangan::class, 'id')],
            'kondisi' => ['required', 'string', Rule::in(array_keys(Barang::KONDISI))],
            'catatan' => ['nullable', 'string', 'max:1000'],
        ]);
    }
}
