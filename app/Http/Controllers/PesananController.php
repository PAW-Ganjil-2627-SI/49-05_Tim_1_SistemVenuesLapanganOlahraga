<?php

namespace App\Http\Controllers;

use App\Models\Lapangan;
use App\Models\Pesanan;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class PesananController extends Controller
{
    // READ
    public function index()
    {
        $lapangan = Lapangan::all();
        $pesanan  = Pesanan::with('lapangan')->orderByDesc('id_pesanan')->get();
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
            'id_lapangan'  => 'required|exists:lapangan,id_lapangan',
            'tanggal_sewa' => 'required|date|after_or_equal:today',
            'jam_mulai'    => 'required|date_format:H:i',
            'jam_selesai'  => 'required|date_format:H:i|after:jam_mulai',
        ], $this->pesan());

        $this->pastikanTidakBentrok($data);

        Pesanan::create($data);

        return redirect()->route('home')->with('success', 'Pesanan berhasil dikirim.');
    }

    // Halaman rekap (dijaga Gate 'lihat-rekap' di route)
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
        // Admin boleh mengubah semua kolom, pengguna hanya boleh mengubah nama penyewa
        if ($request->user()->can('updateLapangan', $pesanan)) {
            $data = $request->validate([
                'nama_penyewa' => 'required|string|max:100',
                'id_lapangan'  => 'required|exists:lapangan,id_lapangan',
                'tanggal_sewa' => 'required|date',
                'jam_mulai'    => 'required|date_format:H:i',
                'jam_selesai'  => 'required|date_format:H:i|after:jam_mulai',
            ], $this->pesan());

            $this->pastikanTidakBentrok($data, $pesanan->id_pesanan);
        } else {
            $data = $request->validate([
                'nama_penyewa' => 'required|string|max:100',
            ]);
        }

        $pesanan->update($data);

        return redirect()->route('home')->with('success', 'Pesanan berhasil diperbarui.');
    }

    public function destroy(Pesanan $pesanan)
    {
        $pesanan->delete();
        return redirect()->route('home')->with('success', 'Pesanan berhasil dihapus.');
    }

    // Pesan error kustom
    private function pesan(): array
    {
        return [
            'tanggal_sewa.after_or_equal' => 'Tanggal sewa tidak boleh sebelum hari ini.',
            'jam_selesai.after'           => 'Jam selesai harus lebih besar dari jam mulai.',
        ];
    }

    // Tolak bila jam sudah dipesan pengguna lain (lapangan & tanggal sama)
    private function pastikanTidakBentrok(array $data, ?int $kecualiId = null): void
    {
        if (Pesanan::bentrok(
            (int) $data['id_lapangan'],
            $data['tanggal_sewa'],
            $data['jam_mulai'].':00',
            $data['jam_selesai'].':00',
            $kecualiId
        )) {
            throw ValidationException::withMessages([
                'jam_mulai' => 'Jam tersebut sudah dipesan pengguna lain pada lapangan dan tanggal yang sama. Silakan pilih jam lain.',
            ]);
        }
    }
}