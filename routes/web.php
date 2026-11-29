
<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\WilayahController;

Route::get('/tes-koneksi', function () {
    DB::connection()->getPdo();

    return Schema::hasTable('pelanggan')
        ? 'Database dan tabel pelanggan berhasil ditemukan.'
        : 'Tabel pelanggan belum ditemukan.';
});

Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.proses');

Route::get('/pelanggan', [PelangganController::class, 'index'])
    ->name('pelanggan.index');

Route::middleware(['auth', 'role:admin,petugas'])->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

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

Route::middleware(['auth', 'role:admin'])->group(function () {

    Route::delete('/pelanggan/{pelanggan}', [PelangganController::class, 'destroy'])
        ->can('manage-pelanggan')
        ->can('delete', 'pelanggan')
        ->name('pelanggan.hapus');
});
Route::get('/wilayah', [WilayahController::class, 'index'])
    ->name('wilayah.index');