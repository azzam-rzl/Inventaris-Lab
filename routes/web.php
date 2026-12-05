<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\PenanggungJawabController;
use App\Http\Controllers\RuanganController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/barang');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:6,1')
        ->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::resource('barang', BarangController::class)->except('show');
    Route::resource('kategori', KategoriController::class)->except('show');
    Route::resource('ruangan', RuanganController::class)->except('show');
    Route::resource('penanggung-jawab', PenanggungJawabController::class)
        ->parameters(['penanggung-jawab' => 'penanggungJawab'])
        ->except('show');
});
