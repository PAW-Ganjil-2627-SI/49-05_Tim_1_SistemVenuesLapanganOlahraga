<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;

class CuacaController extends Controller
{
    public function index()
    {
        $response = Http::get('https://api.bmkg.go.id/publik/prakiraan-cuaca', [
            'adm4' => '32.04.12.2005', 
        ]);

        $json = $response->json();

        $lokasi = $json['lokasi'];               
        $prakiraan = $json['data'][0]['cuaca'];   

        return view('cuaca', compact('lokasi', 'prakiraan'));
    }
}