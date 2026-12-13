<?php

namespace App\Policies;

use App\Models\Peralatan;
use App\Models\User;

class PeralatanPolicy
{

    public function update(User $user, Peralatan $peralatan): bool
    {
        return $user->hasRole('admin')
            || ($user->hasRole('petugas') && $peralatan->tarif_sewa <= 100000);
    }

    public function ubahTarif(User $user, Peralatan $peralatan): bool
    {
        return $user->hasRole('admin');
    }

    public function delete(User $user, Peralatan $peralatan): bool
    {
        return $user->hasRole('admin');
    }
}