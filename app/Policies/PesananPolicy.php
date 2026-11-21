<?php

namespace App\Policies;

use App\Models\Pesanan;
use App\Models\User;

class PesananPolicy
{
    // Boleh mengubah data INI?
    // Syarat isi data: lapangan yang dipesan harus masih ada.
    public function update(User $user, Pesanan $pesanan): bool
    {
        return $user->hasRole('admin', 'pengguna')
            && $pesanan->lapangan !== null;
    }

    // Boleh menghapus data INI?
    public function delete(User $user, Pesanan $pesanan): bool
    {
        return $user->hasRole('admin');
    }

    // Boleh mengganti lapangan pada pesanan INI? (dipakai di Langkah 7.2)
    public function updateLapangan(User $user, Pesanan $pesanan): bool
    {
        return $user->hasRole('admin');
    }
}