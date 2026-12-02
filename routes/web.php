
<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PesananController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CuacaController;

// Publik: bisa diakses tanpa login
Route::get('/', [PesananController::class, 'index'])
    ->name('home');

// Publik: prakiraan cuaca BMKG
Route::get('/cuaca', [CuacaController::class, 'index'])
    ->name('cuaca');

// Hanya untuk yang BELUM login
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.proses');
});

// Hanya untuk yang SUDAH login
Route::middleware('auth')->group(function () {

    // Membuat pesanan: wajib login
    Route::get('/pesanan/tambah', [PesananController::class, 'create'])
        ->name('pesanan.create');

    Route::post('/pesanan', [PesananController::class, 'store'])
        ->name('pesanan.store');

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // Rekap pesanan: menggunakan Gate
    Route::get('/pesanan/rekap', [PesananController::class, 'rekap'])
        ->can('lihat-rekap')
        ->name('pesanan.rekap');

    // Edit pesanan: admin dan pengguna
    Route::middleware('role:admin,pengguna')->group(function () {

        Route::get('/pesanan/{pesanan}/edit', [PesananController::class, 'edit'])
            ->name('pesanan.edit')
            ->can('update', 'pesanan');

        Route::put('/pesanan/{pesanan}', [PesananController::class, 'update'])
            ->name('pesanan.update')
            ->can('update', 'pesanan');
    });

    // Hapus pesanan: khusus admin
    Route::delete('/pesanan/{pesanan}', [PesananController::class, 'destroy'])
        ->name('pesanan.destroy')
        ->middleware('role:admin')
        ->can('delete', 'pesanan');
});
