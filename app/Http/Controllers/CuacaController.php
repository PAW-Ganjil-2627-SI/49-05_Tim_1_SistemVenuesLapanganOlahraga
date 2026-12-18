<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class CuacaController extends Controller
{
    public function index()
    {
        $json = Cache::remember('cuaca-bmkg', 900, function () {
            $response = Http::timeout(10)
                ->acceptJson()
                ->get('https://api.bmkg.go.id/publik/prakiraan-cuaca', [
                    'adm4' => '32.04.12.2005',
                ]);

            $response->throw();

            return $response->json();
        });

        $lokasi = $json['lokasi'] ?? [];

        // Beri nilai default supaya field yang tidak dikirim BMKG tidak bikin error
        $default = [
            'tp'           => 0,
            'weather'      => 0,
            't'            => '-',
            'hu'           => '-',
            'ws'           => '-',
            'weather_desc' => '-',
            'image'        => '',
        ];

        $prakiraan = collect($json['data'][0]['cuaca'] ?? [])
            ->map(fn ($hari) => collect($hari)
                ->map(fn ($jam) => $jam + $default)
                ->all())
            ->all();

        return view('cuaca', compact('lokasi', 'prakiraan'));
    }
}