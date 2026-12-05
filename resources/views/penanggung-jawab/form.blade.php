@extends('layouts.app')

@php
    $judul = $penanggungJawab ? 'Edit Penanggung Jawab' : 'Tambah Penanggung Jawab';
    $nama = old('nama', $penanggungJawab?->nama);
    $kontak = old('kontak', $penanggungJawab?->kontak);
@endphp

@section('title', $judul)

@section('content')
    <header class="app-page-header">
        <h1 class="app-heading">{{ $judul }}</h1>
    </header>

    <form class="app-panel app-edit-form" method="POST"
        action="{{ $penanggungJawab ? route('penanggung-jawab.update', $penanggungJawab) : route('penanggung-jawab.store') }}">
        @csrf
        @if ($penanggungJawab)
            @method('PUT')
        @endif

        @include('inventory.errors')

        <div class="mb-3">
            <label class="form-label" for="nama">Nama penanggung jawab</label>
            <input type="text" class="form-control @error('nama') is-invalid @enderror"
                id="nama" name="nama" value="{{ is_string($nama) ? $nama : '' }}" maxlength="100" required
                @error('nama') aria-invalid="true" @enderror>
        </div>

        <div class="mb-3">
            <label class="form-label" for="kontak">
                Kontak <span class="text-body-secondary fw-normal">(opsional)</span>
            </label>
            <input type="text" class="form-control @error('kontak') is-invalid @enderror"
                id="kontak" name="kontak" value="{{ is_string($kontak) ? $kontak : '' }}" maxlength="100"
                @error('kontak') aria-invalid="true" @enderror>
        </div>

        <div class="d-flex flex-wrap gap-2 pt-2">
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('penanggung-jawab.index') }}" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
@endsection
