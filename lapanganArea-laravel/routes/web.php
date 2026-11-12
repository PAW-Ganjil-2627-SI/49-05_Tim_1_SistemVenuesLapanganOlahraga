<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PesananController;
use Illuminate\Support\Facades\Route;

// Publik: boleh dibuka tanpa login
Route::get('/', [PesananController::class, 'index'])->name('home');
Route::get('/pesanan/tambah', [PesananController::class, 'create'])->name('pesanan.create');
Route::post('/pesanan', [PesananController::class, 'store'])->name('pesanan.store');

// Hanya untuk yang BELUM login (halaman login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.proses');
});

// Hanya untuk yang SUDAH login
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Halaman rekap: dijaga Gate 'lihat-rekap' (Langkah 5)
    Route::get('/pesanan/rekap', [PesananController::class, 'rekap'])
        ->can('lihat-rekap')
        ->name('pesanan.rekap');

    // Di dalam auth: dibatasi lagi berdasarkan peran, lalu Policy per data (Langkah 6)
    Route::middleware('role:admin,pengguna')->group(function () {
        Route::get('/pesanan/{pesanan}/edit', [PesananController::class, 'edit'])
            ->name('pesanan.edit')
            ->can('update', 'pesanan');

        Route::put('/pesanan/{pesanan}', [PesananController::class, 'update'])
            ->name('pesanan.update')
            ->can('update', 'pesanan');
    });

    Route::delete('/pesanan/{pesanan}', [PesananController::class, 'destroy'])
        ->name('pesanan.destroy')
        ->middleware('role:admin')
        ->can('delete', 'pesanan');
});