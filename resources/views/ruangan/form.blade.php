@extends('layouts.app')

@php
    $judul = $ruangan ? 'Edit Ruangan' : 'Tambah Ruangan';
    $kode = old('kode', $ruangan?->kode);
    $nama = old('nama', $ruangan?->nama);
    $penanggungJawabTerpilih = old('penanggung_jawab_id', $ruangan?->penanggung_jawab_id);
@endphp

@section('title', $judul)

@section('content')
    <header class="app-page-header">
        <h1 class="app-heading">{{ $judul }}</h1>
    </header>

    <form class="app-panel app-edit-form" method="POST"
        action="{{ $ruangan ? route('ruangan.update', $ruangan) : route('ruangan.store') }}">
        @csrf
        @if ($ruangan)
            @method('PUT')
        @endif

        @include('inventory.errors')

        <div class="mb-3">
            <label class="form-label" for="kode">Kode ruangan</label>
            <input type="text" class="form-control @error('kode') is-invalid @enderror" id="kode" name="kode"
                value="{{ is_string($kode) ? $kode : '' }}" maxlength="30" required
                @error('kode') aria-invalid="true" @enderror>
        </div>

        <div class="mb-3">
            <label class="form-label" for="nama">Nama ruangan</label>
            <input type="text" class="form-control @error('nama') is-invalid @enderror" id="nama" name="nama"
                value="{{ is_string($nama) ? $nama : '' }}" maxlength="100" required
                @error('nama') aria-invalid="true" @enderror>
        </div>

        <div class="mb-3">
            <label class="form-label" for="penanggung_jawab_id">
                Penanggung jawab <span class="text-body-secondary fw-normal">(opsional)</span>
            </label>
            <select class="form-select @error('penanggung_jawab_id') is-invalid @enderror"
                id="penanggung_jawab_id" name="penanggung_jawab_id"
                @error('penanggung_jawab_id') aria-invalid="true" @enderror>
                <option value="">Pilih penanggung jawab</option>
                @foreach ($daftarPenanggungJawab as $penanggungJawab)
                    <option value="{{ $penanggungJawab->id }}" @selected($penanggungJawabTerpilih == $penanggungJawab->id)>{{ $penanggungJawab->nama }}</option>
                @endforeach
            </select>
        </div>

        <div class="d-flex flex-wrap gap-2 pt-2">
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('ruangan.index') }}" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
@endsection
