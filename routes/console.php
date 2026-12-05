<?php

use App\Models\User;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

Artisan::command('inventaris:buat-petugas', function (): int {
    $name = trim((string) $this->ask('Nama petugas'));
    $username = Str::lower(trim((string) $this->ask('Username petugas')));
    $password = $this->secret('Kata sandi (minimal 8 karakter)');

    $validator = Validator::make([
        'name' => $name,
        'username' => $username,
        'password' => $password,
    ], [
        'name' => ['required', 'string', 'max:255'],
        'username' => ['required', 'string', 'alpha_dash:ascii', 'min:3', 'max:50', 'unique:users,username'],
        'password' => ['required', 'string', 'min:8', 'max:72'],
    ], [], ['name' => 'nama', 'password' => 'kata sandi']);

    if ($validator->fails()) {
        foreach ($validator->errors()->all() as $message) {
            $this->error($message);
        }

        return 1;
    }

    if ($this->secret('Ulangi kata sandi') !== $password) {
        $this->error('Kata sandi tidak sama.');

        return 1;
    }

    User::create($validator->validated());
    $this->info('Akun petugas berhasil dibuat.');

    return 0;
})->purpose('Membuat akun petugas Inventaris Lab');
