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
        // Gate: izin bernama. Hanya admin yang boleh melihat rekap pesanan.
        Gate::define('lihat-rekap', fn (User $user) => $user->hasRole('admin'));
    }
}