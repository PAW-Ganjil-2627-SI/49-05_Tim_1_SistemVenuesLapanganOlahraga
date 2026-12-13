<?php

namespace App\Http\Controllers;

use App\Models\Lapangan;
use App\Models\Pesanan;
use Illuminate\Http\Request;

class PesananController extends Controller
{
    public function index()
    {
        $lapangan = Lapangan::all();

        $pesanan = Pesanan::with('lapangan')
            ->orderByDesc('id_pesanan')
            ->get();

        return view('pesanan.index', compact('lapangan', 'pesanan'));
    }

    public function create()
    {
        $daftar = Lapangan::all();

        return view('pesanan.tambah', compact('daftar'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_penyewa' => 'required|string|max:100',
            'id_lapangan' => 'required|exists:lapangan,id_lapangan',
        ]);

        Pesanan::create($data);

        return redirect()
            ->route('pesanan.index')
            ->with('success', 'Pesanan berhasil dikirim.');
    }

    public function rekap()
    {
        $rekap = Lapangan::withCount('pesanan')->get();

        return view('pesanan.rekap', compact('rekap'));
    }

    public function edit(Pesanan $pesanan)
    {
        $daftar = Lapangan::all();

        return view('pesanan.edit', compact('pesanan', 'daftar'));
    }

    public function update(Request $request, Pesanan $pesanan)
    {
        if ($request->user()->can('updateLapangan', $pesanan)) {
            $data = $request->validate([
                'nama_penyewa' => 'required|string|max:100',
                'id_lapangan' => 'required|exists:lapangan,id_lapangan',
            ]);
        } else {
            $data = $request->validate([
                'nama_penyewa' => 'required|string|max:100',
            ]);
        }

        $pesanan->update($data);

        return redirect()
            ->route('pesanan.index')
            ->with('success', 'Pesanan berhasil diperbarui.');
    }

    public function destroy(Pesanan $pesanan)
    {
        $pesanan->delete();

        return redirect()
            ->route('pesanan.index')
            ->with('success', 'Pesanan berhasil dihapus.');
    }
}
