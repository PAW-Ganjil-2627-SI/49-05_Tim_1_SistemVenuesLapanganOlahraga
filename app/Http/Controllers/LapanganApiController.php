<?php

namespace App\Http\Controllers;

use App\Models\Lapangan;
use Illuminate\Http\JsonResponse;

class LapanganApiController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(
            Lapangan::query()->select([
                'id_lapangan',
                'nama_lapangan',
                'jenis_rumput',
                'ukuran',
                'status_fisik',
                'harga_per_jam',
            ])->get()
        );
    }
}