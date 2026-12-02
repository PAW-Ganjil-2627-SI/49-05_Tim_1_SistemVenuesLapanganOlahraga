<?php

namespace App\Http\Controllers;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;

class CuacaController extends Controller
{
    public function index()
    {
        try {
            $response = Http::timeout(30)
                ->retry(2, 500, throw: false)
                ->get('https://api.bmkg.go.id/publik/prakiraan-cuaca', [
                    'adm4' => '32.04.12.2005',
                ]);
        } catch (ConnectionException $e) {
            return view('cuaca', ['error' => 'Tidak dapat terhubung ke server BMKG.']);
        }

        if ($response->failed()) {
            return view('cuaca', ['error' => 'Data cuaca gagal diambil (status ' . $response->status() . ').']);
        }

        $json = $response->json();

        $lokasi    = $json['lokasi'] ?? null;
        $prakiraan = collect($json['data'][0]['cuaca'] ?? [])->flatten(1);

        if (! $lokasi || $prakiraan->isEmpty()) {
            return view('cuaca', ['error' => 'Data cuaca dari BMKG kosong atau formatnya berubah.']);
        }

        return view('cuaca', compact('lokasi', 'prakiraan'));
    }
}