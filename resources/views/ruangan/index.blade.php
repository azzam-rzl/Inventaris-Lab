@extends('layouts.app')

@section('title', 'Ruangan')

@section('content')
    <header class="app-page-header">
        <div>
            <h1 class="app-heading">Ruangan</h1>
            <p class="app-count text-body-secondary mb-0">{{ $daftarRuangan->total() }} data tercatat</p>
        </div>
        <a href="{{ route('ruangan.create') }}" class="btn btn-primary">Tambah Ruangan</a>
    </header>

    <section class="app-panel" aria-label="Daftar Ruangan">
        @if ($daftarRuangan->isEmpty())
            <p class="p-4 mb-0 text-body-secondary">Belum ada data di halaman ini.</p>
        @else
            <div class="table-responsive app-table-scroll" tabindex="0" role="region" aria-label="Tabel Ruangan">
                <table class="table app-table align-middle mb-0">
                    <thead>
                        <tr>
                            <th scope="col">Kode</th>
                            <th scope="col">Nama ruangan</th>
                            <th scope="col">Penanggung jawab</th>
                            <th scope="col">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($daftarRuangan as $ruangan)
                            <tr>
                                <td>{{ $ruangan->kode }}</td>
                                <td>{{ $ruangan->nama }}</td>
                                <td>{{ $ruangan->penanggungJawab?->nama ?? 'Belum ditentukan' }}</td>
                                <td>
                                    @include('inventory.actions', [
                                        'editUrl' => route('ruangan.edit', $ruangan),
                                        'deleteUrl' => route('ruangan.destroy', $ruangan),
                                    ])
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

        @include('inventory.pagination', ['items' => $daftarRuangan])
    </section>
@endsection
