@extends('layouts.app')

@section('title', 'Masuk')

@section('content')
    <div class="app-auth-card">
        <span class="app-brand-mark" aria-hidden="true">IL</span>
        <h1 class="app-heading">Masuk ke Inventaris Lab</h1>
        <p class="text-body-secondary mb-4">Gunakan akun petugas untuk mengelola inventaris laboratorium.</p>

        <form action="{{ route('login.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label" for="username">Username</label>
                <input type="text" class="form-control @error('username') is-invalid @enderror" id="username"
                    name="username" value="{{ is_string(old('username')) ? old('username') : '' }}"
                    autocomplete="username" autocapitalize="none" maxlength="50" required
                    @error('username') aria-invalid="true" aria-describedby="username-error" @enderror>
                @error('username')
                    <div id="username-error" class="invalid-feedback" role="alert">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <label class="form-label" for="password">Kata sandi</label>
                <input type="password" class="form-control @error('password') is-invalid @enderror" id="password"
                    name="password" autocomplete="current-password" required
                    @error('password') aria-invalid="true" aria-describedby="password-error" @enderror>
                @error('password')
                    <div id="password-error" class="invalid-feedback" role="alert">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary w-100">Masuk</button>
        </form>
    </div>
@endsection
