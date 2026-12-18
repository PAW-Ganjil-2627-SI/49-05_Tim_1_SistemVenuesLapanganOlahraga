<?php

namespace Database\Seeders;

use App\Models\Peralatan;
use Illuminate\Database\Seeder;

class PeralatanSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['Raket Badminton',   'Raket',  25000],
            ['Raket Tenis',       'Raket',  40000],
            ['Raket Padel Pro',   'Raket', 120000],
            ['Bola Futsal',       'Bola',   15000],
            ['Bola Basket',       'Bola',   20000],
            ['Sepatu Futsal',     'Sepatu', 30000],
            ['Sepatu Sepak Bola', 'Sepatu', 35000],
        ];

        foreach ($data as [$nama, $kategori, $tarif]) {
            Peralatan::updateOrCreate(
                ['nama_alat' => $nama],
                ['kategori' => $kategori, 'tarif_sewa' => $tarif]
            );
        }
    }
}