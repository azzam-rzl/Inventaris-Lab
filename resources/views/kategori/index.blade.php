@extends('layouts.app')

@section('title', 'Kategori')

@section('content')
    <header class="app-page-header">
        <div>
            <h1 class="app-heading">Kategori</h1>
            <p class="app-count text-body-secondary mb-0">{{ $daftarKategori->total() }} data tercatat</p>
        </div>
        <a href="{{ route('kategori.create') }}" class="btn btn-primary">Tambah Kategori</a>
    </header>

    <section class="app-panel" aria-label="Daftar Kategori">
        @if ($daftarKategori->isEmpty())
            <p class="p-4 mb-0 text-body-secondary">Belum ada data di halaman ini.</p>
        @else
            <div class="table-responsive app-table-scroll" tabindex="0" role="region" aria-label="Tabel Kategori">
                <table class="table app-table align-middle mb-0">
                    <thead>
                        <tr>
                            <th scope="col">Nama kategori</th>
                            <th scope="col">Deskripsi</th>
                            <th scope="col">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($daftarKategori as $kategori)
                            <tr>
                                <td>{{ $kategori->nama }}</td>
                                <td>{{ filled($kategori->deskripsi) ? $kategori->deskripsi : '–' }}</td>
                                <td>
                                    @include('inventory.actions', [
                                        'editUrl' => route('kategori.edit', $kategori),
                                        'deleteUrl' => route('kategori.destroy', $kategori),
                                    ])
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

        @include('inventory.pagination', ['items' => $daftarKategori])
    </section>
@endsection
