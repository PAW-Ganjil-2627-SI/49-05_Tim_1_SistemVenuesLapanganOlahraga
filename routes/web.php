<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CuacaController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\PeralatanController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\WilayahController;
use App\Models\Lapangan;
use App\Models\Pelanggan;
use App\Models\Peralatan;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Modul LAPANGAN (pesanan lapangan + cuaca)
|--------------------------------------------------------------------------
*/

// Publik: beranda = daftar lapangan & pesanan
Route::get('/lapangan', [PesananController::class, 'index'])
    ->name('home');

// Prakiraan cuaca BMKG
Route::get('/cuaca', [CuacaController::class, 'index'])
    ->name('cuaca');

// Publik: daftar peralatan (dipindah dari '/' ke '/peralatan' karena '/' dipakai beranda lapangan)
Route::get('/peralatan', [PeralatanController::class, 'index'])
    ->name('peralatan.index');

// Daftar wilayah
Route::get('/wilayah', [WilayahController::class, 'index'])
    ->name('wilayah.index');

/*
|--------------------------------------------------------------------------
| Modul PELANGGAN (member)
|--------------------------------------------------------------------------
*/

// Publik: daftar pelanggan
Route::get('/pelanggan', [PelangganController::class, 'index'])
    ->name('pelanggan.index');

// API publik untuk deployment
Route::get('/api/lapangan', function () {
    return Lapangan::all();
})->name('api.lapangan');

Route::get('/api/pelanggan', function () {
    return Pelanggan::all();
})->name('api.pelanggan');

// Hanya untuk yang BELUM login
Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.proses');

});

// ==========================================
// ROUTE KHUSUS PENGGUNA YANG SUDAH LOGIN
// ==========================================

Route::middleware('auth')->group(function () {

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // Membuat pesanan: wajib login
    Route::get('/pesanan/tambah', [PesananController::class, 'create'])
        ->name('pesanan.create');

    Route::post('/pesanan', [PesananController::class, 'store'])
        ->name('pesanan.store');

    // Rekap pesanan: hanya admin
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


    // Daftar pengguna: hanya admin
    Route::get('/pengguna', [UserController::class, 'index'])
        ->can('kelola-pengguna')
        ->name('pengguna.index');

    // --------------------------------------
    // PERALATAN
    // --------------------------------------

    // Tambah dan edit: admin dan petugas
    Route::middleware('peran:admin,petugas')->group(function () {

        Route::get('/peralatan/create', [PeralatanController::class, 'create'])
            ->name('peralatan.create');

        Route::post('/peralatan', [PeralatanController::class, 'store'])
            ->name('peralatan.store');

        Route::get('/peralatan/{peralatan}/edit', [PeralatanController::class, 'edit'])
            ->name('peralatan.edit')
            ->can('update', 'peralatan');

        Route::put('/peralatan/{peralatan}', [PeralatanController::class, 'update'])
            ->name('peralatan.update')
            ->can('update', 'peralatan');

    });

    // Hapus peralatan: khusus admin
    Route::delete('/peralatan/{peralatan}', [PeralatanController::class, 'destroy'])
        ->name('peralatan.destroy')
        ->middleware('peran:admin')
        ->can('delete', 'peralatan');

    // ---------- Modul PELANGGAN ----------

    // Tambah dan edit: admin dan petugas
    Route::middleware('role:admin,petugas')->group(function () {
        Route::get('/pelanggan/tambah', [PelangganController::class, 'create'])
            ->name('pelanggan.tambah');

        Route::post('/pelanggan', [PelangganController::class, 'store'])
            ->name('pelanggan.simpan');

        Route::get('/pelanggan/{pelanggan}/edit', [PelangganController::class, 'edit'])
            ->can('update', 'pelanggan')
            ->name('pelanggan.edit');

        Route::put('/pelanggan/{pelanggan}', [PelangganController::class, 'update'])
            ->can('update', 'pelanggan')
            ->name('pelanggan.update');
    });

    // Hapus: khusus admin (middleware + Gate + Policy)
    Route::delete('/pelanggan/{pelanggan}', [PelangganController::class, 'destroy'])
        ->middleware('role:admin')
        ->can('manage-pelanggan')
        ->can('delete', 'pelanggan')
        ->name('pelanggan.hapus');
});

// Endpoint API untuk praktikum deployment
Route::get('/api/peralatan', function () {
    return \App\Models\Peralatan::all();
});