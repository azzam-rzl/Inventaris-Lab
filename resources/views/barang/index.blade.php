@extends('layouts.app')

@section('title', 'Barang')

@section('content')
    <header class="app-page-header">
        <div>
            <h1 class="app-heading">Barang</h1>
            <p class="app-count text-body-secondary mb-0">{{ $daftarBarang->total() }} data tercatat</p>
        </div>
        <a href="{{ route('barang.create') }}" class="btn btn-primary">Tambah Barang</a>
    </header>

    <section class="app-panel" aria-label="Daftar Barang">
        @if ($daftarBarang->isEmpty())
            <p class="p-4 mb-0 text-body-secondary">Belum ada data di halaman ini.</p>
        @else
            <div class="table-responsive app-table-scroll" tabindex="0" role="region" aria-label="Tabel Barang">
                <table class="table app-table align-middle mb-0">
                    <thead>
                        <tr>
                            <th scope="col">Kode</th>
                            <th scope="col">Nama barang</th>
                            <th scope="col">Kategori</th>
                            <th scope="col">Ruangan</th>
                            <th scope="col">Penanggung jawab</th>
                            <th scope="col">Kondisi</th>
                            <th scope="col">Catatan</th>
                            <th scope="col">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($daftarBarang as $barang)
                            <tr>
                                <td>{{ $barang->kode }}</td>
                                <td>{{ $barang->nama }}</td>
                                <td>{{ $barang->kategori->nama }}</td>
                                <td>{{ $barang->ruangan->nama }}</td>
                                <td>{{ $barang->ruangan->penanggungJawab?->nama ?? 'Belum ditentukan' }}</td>
                                <td>
                                    @if ($barang->kondisi === 'baik')
                                        <span class="app-condition app-condition-good">Baik</span>
                                    @elseif ($barang->kondisi === 'perlu_perbaikan')
                                        <span class="app-condition app-condition-repair">Perlu perbaikan</span>
                                    @elseif ($barang->kondisi === 'rusak')
                                        <span class="app-condition app-condition-broken">Rusak</span>
                                    @else
                                        {{ $barang->kondisi }}
                                    @endif
                                </td>
                                <td>{{ $barang->catatan ?? '–' }}</td>
                                <td>
                                    @include('inventory.actions', [
                                        'editUrl' => route('barang.edit', $barang),
                                        'deleteUrl' => route('barang.destroy', $barang),
                                    ])
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

        @include('inventory.pagination', ['items' => $daftarBarang])
    </section>
@endsection
