<?php

namespace Database\Seeders;

use App\Models\Lapangan;
use Illuminate\Database\Seeder;

class LapanganSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            1 => ['Futsal Garuda',        'Rumput Sintetis', '40 x 20 m',  'Baik', 150000],
            2 => ['Stadion Mini Elang',   'Rumput Alami',    '90 x 45 m',  'Baik', 350000],
            3 => ['Arena Utama Macan',    'Rumput Alami',    '100 x 60 m', 'Baik', 500000],
            4 => ['Futsal Rajawali',      'Vinyl',           '38 x 18 m',  'Baik', 120000],
            5 => ['Mini Soccer Banteng',  'Rumput Sintetis', '60 x 40 m',  'Baik', 250000],
            6 => ['Lapangan Cendrawasih', 'Rumput Sintetis', '50 x 30 m',  'Baik', 200000],
            7 => ['Lapangan Saparua', 'Rumput Sintetis', '100 x 50m', 'Baik', 350000],
            8 => ['Merpati',       'Vinyl',           '40 x 20 m',  'Baik', 130000]
        ];

        foreach ($data as $id => [$nama, $rumput, $ukuran, $status, $harga]) {
            Lapangan::updateOrCreate(['id_lapangan' => $id], [
                'nama_lapangan' => $nama,
                'jenis_rumput'  => $rumput,
                'ukuran'        => $ukuran,
                'status_fisik'  => $status,
                'harga_per_jam' => $harga,
            ]);
        }
    }
}