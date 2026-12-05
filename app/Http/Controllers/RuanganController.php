<?php

namespace App\Http\Controllers;

use App\Models\PenanggungJawab;
use App\Models\Ruangan;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class RuanganController extends Controller
{
    public function index(): View
    {
        $daftarRuangan = Ruangan::with('penanggungJawab')->orderBy('kode')->paginate(10);

        return view('ruangan.index', ['daftarRuangan' => $daftarRuangan]);
    }

    public function create(): View
    {
        return $this->form();
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateRuangan($request);
        Ruangan::create($data);

        return to_route('ruangan.index')->with('success', 'Ruangan berhasil ditambahkan.');
    }

    public function edit(Ruangan $ruangan): View
    {
        return $this->form($ruangan);
    }

    public function update(Request $request, Ruangan $ruangan): RedirectResponse
    {
        $data = $this->validateRuangan($request, $ruangan);
        $ruangan->update($data);

        return to_route('ruangan.index')->with('success', 'Ruangan berhasil diperbarui.');
    }

    public function destroy(Ruangan $ruangan): RedirectResponse
    {
        try {
            $ruangan->delete();
        } catch (QueryException $exception) {
            if ($ruangan->barang()->exists()) {
                return to_route('ruangan.index')->with('error', 'Pindahkan barang ke ruangan lain sebelum menghapus ruangan ini.');
            }

            throw $exception;
        }

        return to_route('ruangan.index')->with('success', 'Ruangan berhasil dihapus.');
    }

    private function form(?Ruangan $ruangan = null): View
    {
        return view('ruangan.form', [
            'ruangan' => $ruangan,
            'daftarPenanggungJawab' => PenanggungJawab::orderBy('nama')->get(['id', 'nama']),
        ]);
    }

    private function validateRuangan(Request $request, ?Ruangan $ruangan = null): array
    {
        $kode = $request->input('kode');
        if (is_string($kode)) {
            $request->merge(['kode' => Str::upper($kode)]);
        }

        return $request->validate([
            'kode' => ['required', 'string', 'max:30', Rule::unique(Ruangan::class)->ignore($ruangan?->id)],
            'nama' => ['required', 'string', 'max:100'],
            'penanggung_jawab_id' => ['nullable', 'integer', Rule::exists(PenanggungJawab::class, 'id')],
        ]);
    }
}
