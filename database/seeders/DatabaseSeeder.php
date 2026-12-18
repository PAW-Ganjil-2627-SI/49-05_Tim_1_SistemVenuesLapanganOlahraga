<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            LapanganSeeder::class,
            PeralatanSeeder::class,
            PelangganSeeder::class,
         ]);

        // Dipakai kedua modul
        User::updateOrCreate(['username' => 'admin'], [
            'password' => Hash::make('admin123'),
            'role'     => 'admin',
        ]);

        // Modul lapangan
        User::updateOrCreate(['username' => 'pengguna'], [
            'password' => Hash::make('pengguna123'),
            'role'     => 'pengguna',
        ]);

        // Modul peralatan
        User::updateOrCreate(['username' => 'petugas'], [
            'password' => Hash::make('petugas123'),
            'role'     => 'petugas',
        ]);
    }
}