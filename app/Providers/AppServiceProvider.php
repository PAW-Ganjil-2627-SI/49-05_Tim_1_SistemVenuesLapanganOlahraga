<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Modul lapangan: hanya admin yang boleh melihat rekap pesanan.
        Gate::define('lihat-rekap', fn (User $user) => $user->hasRole('admin'));

        // Modul peralatan: hanya admin yang boleh mengelola pengguna.
        Gate::define('kelola-pengguna', fn (User $user) => $user->hasRole('admin'));

                // Modul pelanggan: hanya admin yang boleh menghapus member.
        Gate::define('manage-pelanggan', fn (User $user) => $user->hasRole('admin'));
    }
}
