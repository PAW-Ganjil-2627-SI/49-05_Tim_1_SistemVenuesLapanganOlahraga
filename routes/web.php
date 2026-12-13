
<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PeralatanController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\WilayahController;
use App\Http\Controllers\PelangganController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PeralatanController::class, 'index'])
    ->name('peralatan.index');

Route::get('/pelanggan', [PelangganController::class, 'index'])
    ->name('pelanggan.index');

Route::get('/pesanan', [PesananController::class, 'index'])
    ->name('pesanan.index');

// LOGIN
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.proses');
});

Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // PELANGGAN
    Route::middleware('peran:admin,petugas')->group(function () {
        Route::get('/pelanggan/tambah', [PelangganController::class, 'create'])
            ->name('pelanggan.create');

        Route::post('/pelanggan', [PelangganController::class, 'store'])
            ->name('pelanggan.store');

        Route::get('/pelanggan/{pelanggan}/edit', [PelangganController::class, 'edit'])
            ->can('update', 'pelanggan')
            ->name('pelanggan.edit');

        Route::put('/pelanggan/{pelanggan}', [PelangganController::class, 'update'])
            ->can('update', 'pelanggan')
            ->name('pelanggan.update');
    });

    Route::delete('/pelanggan/{pelanggan}', [PelangganController::class, 'destroy'])
        ->middleware('peran:admin')
        ->can('delete', 'pelanggan')
        ->name('pelanggan.destroy');

    Route::middleware('peran:admin,petugas')->group(function () {
        Route::get('/peralatan/create', [PeralatanController::class, 'create'])
            ->name('peralatan.create');

        Route::post('/peralatan', [PeralatanController::class, 'store'])
            ->name('peralatan.store');

        Route::get('/peralatan/{peralatan}/edit', [PeralatanController::class, 'edit'])
            ->can('update', 'peralatan')
            ->name('peralatan.edit');

        Route::put('/peralatan/{peralatan}', [PeralatanController::class, 'update'])
            ->can('update', 'peralatan')
            ->name('peralatan.update');
    });

    Route::delete('/peralatan/{peralatan}', [PeralatanController::class, 'destroy'])
        ->middleware('peran:admin')
        ->can('delete', 'peralatan')
        ->name('peralatan.destroy');

    Route::middleware('peran:admin,petugas')->group(function () {
        Route::get('/pesanan/tambah', [PesananController::class, 'create'])
            ->name('pesanan.create');

        Route::post('/pesanan', [PesananController::class, 'store'])
            ->name('pesanan.store');

        Route::get('/pesanan/{pesanan}/edit', [PesananController::class, 'edit'])
            ->can('update', 'pesanan')
            ->name('pesanan.edit');

        Route::put('/pesanan/{pesanan}', [PesananController::class, 'update'])
            ->can('update', 'pesanan')
            ->name('pesanan.update');
    });

    Route::delete('/pesanan/{pesanan}', [PesananController::class, 'destroy'])
        ->can('delete', 'pesanan')
        ->name('pesanan.destroy');

    Route::get('/pesanan/rekap', [PesananController::class, 'rekap'])
        ->can('lihat-rekap')
        ->name('pesanan.rekap');

    Route::get('/pengguna', [UserController::class, 'index'])
        ->can('kelola-pengguna')
        ->name('pengguna.index');
});

Route::get('/wilayah', [WilayahController::class, 'index'])
    ->name('wilayah.index');

    Route::get('/api/pelanggan', function () {
    return \App\Models\Pelanggan::all();
});