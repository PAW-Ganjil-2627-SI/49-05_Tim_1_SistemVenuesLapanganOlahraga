
<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PeralatanController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\WilayahController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PeralatanController::class, 'index'])->name('peralatan.index');

// Hanya untuk yang BELUM login (halaman login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.proses');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Langkah 5: dijaga Gate (hanya admin)
    Route::get('/pengguna', [UserController::class, 'index'])
        ->can('kelola-pengguna')
        ->name('pengguna.index');

    Route::middleware('peran:admin,petugas')->group(function () {
        Route::get('/peralatan/create', [PeralatanController::class, 'create'])->name('peralatan.create');
        Route::post('/peralatan', [PeralatanController::class, 'store'])->name('peralatan.store');

        // Langkah 6: dijaga Policy (aturan per data)
        Route::get('/peralatan/{peralatan}/edit', [PeralatanController::class, 'edit'])
            ->name('peralatan.edit')
            ->can('update', 'peralatan');

        Route::put('/peralatan/{peralatan}', [PeralatanController::class, 'update'])
            ->name('peralatan.update')
            ->can('update', 'peralatan');
    });

    Route::delete('/peralatan/{peralatan}', [PeralatanController::class, 'destroy'])
        ->name('peralatan.destroy')
        ->middleware('peran:admin')
        ->can('delete', 'peralatan');
});

// W11 API - Wilayah
Route::get('/wilayah', [WilayahController::class, 'index'])
    ->name('wilayah.index');
