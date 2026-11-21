<?php

namespace App\Policies;

use App\Models\Pelanggan;
use App\Models\User;

class PelangganPolicy
{
    public function update(User $user, Pelanggan $pelanggan): bool
    {
        return $user->hasRole('admin', 'petugas');
    }

    public function delete(User $user, Pelanggan $pelanggan): bool
    {
        return $user->hasRole('admin');
    }
}
