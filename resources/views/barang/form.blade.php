@extends('layouts.app')

@php
    $judul = $barang ? 'Edit Barang' : 'Tambah Barang';
    $kode = old('kode', $barang?->kode);
    $nama = old('nama', $barang?->nama);
    $catatan = old('catatan', $barang?->catatan);
    $kategoriTerpilih = old('kategori_id', $barang?->kategori_id);
    $ruanganTerpilih = old('ruangan_id', $barang?->ruangan_id);
    $kondisiTerpilih = old('kondisi', $barang?->kondisi ?? 'baik');
@endphp

@section('title', $judul)

@section('content')
    <header class="app-page-header">
        <h1 class="app-heading">{{ $judul }}</h1>
    </header>

    <form class="app-panel app-edit-form" method="POST"
        action="{{ $barang ? route('barang.update', $barang) : route('barang.store') }}">
        @csrf
        @if ($barang)
            @method('PUT')
        @endif

        @include('inventory.errors')

        <div class="mb-3">
            <label class="form-label" for="kode">Kode barang</label>
            <input type="text" class="form-control @error('kode') is-invalid @enderror" id="kode" name="kode"
                value="{{ is_string($kode) ? $kode : '' }}" maxlength="30" required
                @error('kode') aria-invalid="true" @enderror>
        </div>

        <div class="mb-3">
            <label class="form-label" for="nama">Nama barang</label>
            <input type="text" class="form-control @error('nama') is-invalid @enderror" id="nama" name="nama"
                value="{{ is_string($nama) ? $nama : '' }}" maxlength="100" required
                @error('nama') aria-invalid="true" @enderror>
        </div>

        <div class="mb-3">
            <label class="form-label" for="kategori_id">Kategori</label>
            <select class="form-select @error('kategori_id') is-invalid @enderror" id="kategori_id" name="kategori_id" required
                @error('kategori_id') aria-invalid="true" @enderror>
                <option value="">Pilih kategori</option>
                @foreach ($daftarKategori as $kategori)
                    <option value="{{ $kategori->id }}" @selected($kategoriTerpilih == $kategori->id)>{{ $kategori->nama }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label" for="ruangan_id">Ruangan</label>
            <select class="form-select @error('ruangan_id') is-invalid @enderror" id="ruangan_id" name="ruangan_id" required
                @error('ruangan_id') aria-invalid="true" @enderror>
                <option value="">Pilih ruangan</option>
                @foreach ($daftarRuangan as $ruangan)
                    <option value="{{ $ruangan->id }}" @selected($ruanganTerpilih == $ruangan->id)>{{ $ruangan->kode }} - {{ $ruangan->nama }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label" for="kondisi">Kondisi</label>
            <select class="form-select @error('kondisi') is-invalid @enderror" id="kondisi" name="kondisi" required
                @error('kondisi') aria-invalid="true" @enderror>
                <option value="">Pilih kondisi</option>
                @foreach ($daftarKondisi as $nilai => $label)
                    <option value="{{ $nilai }}" @selected($kondisiTerpilih === $nilai)>{{ $label }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label" for="catatan">
                Catatan <span class="text-body-secondary fw-normal">(opsional)</span>
            </label>
            <textarea class="form-control @error('catatan') is-invalid @enderror" id="catatan" name="catatan" rows="3"
                maxlength="1000" @error('catatan') aria-invalid="true" @enderror>{{ is_string($catatan) ? $catatan : '' }}</textarea>
        </div>

        <div class="d-flex flex-wrap gap-2 pt-2">
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('barang.index') }}" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
@endsection
