<?php

namespace App\Http\Controllers;

use App\Models\PenanggungJawab;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PenanggungJawabController extends Controller
{
    public function index(): View
    {
        $daftarPenanggungJawab = PenanggungJawab::orderBy('nama')->orderBy('id')->paginate(10);

        return view('penanggung-jawab.index', ['daftarPenanggungJawab' => $daftarPenanggungJawab]);
    }

    public function create(): View
    {
        return view('penanggung-jawab.form', ['penanggungJawab' => null]);
    }

    public function store(Request $request): RedirectResponse
    {
        PenanggungJawab::create($this->validatePenanggungJawab($request));

        return to_route('penanggung-jawab.index')->with('success', 'Penanggung jawab berhasil ditambahkan.');
    }

    public function edit(PenanggungJawab $penanggungJawab): View
    {
        return view('penanggung-jawab.form', ['penanggungJawab' => $penanggungJawab]);
    }

    public function update(Request $request, PenanggungJawab $penanggungJawab): RedirectResponse
    {
        $penanggungJawab->update($this->validatePenanggungJawab($request));

        return to_route('penanggung-jawab.index')->with('success', 'Penanggung jawab berhasil diperbarui.');
    }

    public function destroy(PenanggungJawab $penanggungJawab): RedirectResponse
    {
        try {
            $penanggungJawab->delete();
        } catch (QueryException $exception) {
            if ($penanggungJawab->ruangan()->exists()) {
                return to_route('penanggung-jawab.index')->with('error', 'Tetapkan penanggung jawab baru pada ruangan yang terkait sebelum menghapus data ini.');
            }

            throw $exception;
        }

        return to_route('penanggung-jawab.index')->with('success', 'Penanggung jawab berhasil dihapus.');
    }

    private function validatePenanggungJawab(Request $request): array
    {
        return $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'kontak' => ['nullable', 'string', 'max:100'],
        ]);
    }
}
