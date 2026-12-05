@extends('layouts.app')

@php
    $judul = $kategori ? 'Edit Kategori' : 'Tambah Kategori';
    $nama = old('nama', $kategori?->nama);
    $deskripsi = old('deskripsi', $kategori?->deskripsi);
@endphp

@section('title', $judul)

@section('content')
    <header class="app-page-header">
        <h1 class="app-heading">{{ $judul }}</h1>
    </header>

    <form class="app-panel app-edit-form" method="POST"
        action="{{ $kategori ? route('kategori.update', $kategori) : route('kategori.store') }}">
        @csrf
        @if ($kategori)
            @method('PUT')
        @endif

        @include('inventory.errors')

        <div class="mb-3">
            <label class="form-label" for="nama">Nama kategori</label>
            <input type="text" class="form-control @error('nama') is-invalid @enderror"
                id="nama" name="nama" value="{{ is_string($nama) ? $nama : '' }}" maxlength="100" required
                @error('nama') aria-invalid="true" @enderror>
        </div>

        <div class="mb-3">
            <label class="form-label" for="deskripsi">
                Deskripsi <span class="text-body-secondary fw-normal">(opsional)</span>
            </label>
            <textarea class="form-control @error('deskripsi') is-invalid @enderror"
                id="deskripsi" name="deskripsi" rows="3" maxlength="1000"
                @error('deskripsi') aria-invalid="true" @enderror>{{ is_string($deskripsi) ? $deskripsi : '' }}</textarea>
        </div>

        <div class="d-flex flex-wrap gap-2 pt-2">
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('kategori.index') }}" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
@endsection
