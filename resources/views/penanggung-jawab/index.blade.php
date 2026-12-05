@extends('layouts.app')

@section('title', 'Penanggung Jawab')

@section('content')
    <header class="app-page-header">
        <div>
            <h1 class="app-heading">Penanggung Jawab</h1>
            <p class="app-count text-body-secondary mb-0">{{ $daftarPenanggungJawab->total() }} data tercatat</p>
        </div>
        <a href="{{ route('penanggung-jawab.create') }}" class="btn btn-primary">Tambah Penanggung Jawab</a>
    </header>

    <section class="app-panel" aria-label="Daftar Penanggung Jawab">
        @if ($daftarPenanggungJawab->isEmpty())
            <p class="p-4 mb-0 text-body-secondary">Belum ada data di halaman ini.</p>
        @else
            <div class="table-responsive app-table-scroll" tabindex="0" role="region" aria-label="Tabel Penanggung Jawab">
                <table class="table app-table align-middle mb-0">
                    <thead>
                        <tr>
                            <th scope="col">Nama penanggung jawab</th>
                            <th scope="col">Kontak</th>
                            <th scope="col">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($daftarPenanggungJawab as $penanggungJawab)
                            <tr>
                                <td>{{ $penanggungJawab->nama }}</td>
                                <td>{{ filled($penanggungJawab->kontak) ? $penanggungJawab->kontak : '–' }}</td>
                                <td>
                                    @include('inventory.actions', [
                                        'editUrl' => route('penanggung-jawab.edit', $penanggungJawab),
                                        'deleteUrl' => route('penanggung-jawab.destroy', $penanggungJawab),
                                    ])
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

        @include('inventory.pagination', ['items' => $daftarPenanggungJawab])
    </section>
@endsection
