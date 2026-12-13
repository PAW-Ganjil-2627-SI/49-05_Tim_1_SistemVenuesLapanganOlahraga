<?php

namespace App\Policies;

use App\Models\Pesanan;
use App\Models\User;

class PesananPolicy
{
    public function update(User $user, Pesanan $pesanan): bool
    {
        return $user->hasRole('admin', 'petugas')
            && $pesanan->lapangan !== null;
    }

    public function delete(User $user, Pesanan $pesanan): bool
    {
        return $user->hasRole('admin');
    }

    public function updateLapangan(User $user, Pesanan $pesanan): bool
    {
        return $user->hasRole('admin');
    }
}
