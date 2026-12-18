<?php

namespace Database\Seeders;

use App\Models\Pelanggan;
use Illuminate\Database\Seeder;

class PelangganSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['Budi Santoso',  'budi@example.com',  '081234567801', 'VIP'],
            ['Siti Rahmawati', 'siti@example.com', '081234567802', 'Gold'],
            ['Andi Pratama',  'andi@example.com',  '081234567803', 'Basic'],
            ['Dewi Lestari',  'dewi@example.com',  '081234567804', 'Gold'],
        ];

        foreach ($data as [$nama, $email, $nomor, $level]) {
            Pelanggan::updateOrCreate(
                ['email' => $email],
                ['nama' => $nama, 'nomor' => $nomor, 'levelmember' => $level]
            );
        }
    }
}