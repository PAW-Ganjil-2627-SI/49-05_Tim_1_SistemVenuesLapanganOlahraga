@extends('layouts.lapangan')

@section('title', 'Penyewaan Lapangan Olahraga')

@section('content')
    <div class="header">
        <h1>Penyewaan Lapangan Olahraga</h1>
        <p>Pilih lapangan favoritmu dan main bareng teman</p>
    </div>

    <div class="kotak">
        <h2>Daftar Lapangan</h2>
        <table class="tabel">
            <tr>
                <th>Nama Lapangan</th>
                <th>Jenis Rumput</th>
                <th>Ukuran</th>
                <th>Status Fisik</th>
                <th>Harga Sewa / Jam</th>
            </tr>
            @forelse ($lapangan as $l)
                <tr>
                    <td>{{ $l->nama_lapangan }}</td>
                    <td>{{ $l->jenis_rumput }}</td>
                    <td>{{ $l->ukuran }}</td>
                    <td>{{ $l->status_fisik }}</td>
                    <td>Rp {{ number_format($l->harga_per_jam, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr><td colspan="5">Belum ada data lapangan.</td></tr>
            @endforelse
        </table>
    </div>

    <div class="kotak">
        <h2>Daftar Pesanan</h2>
        <table class="tabel">
            <tr>
                <th>Nama Penyewa</th>
                <th>Lapangan</th>
                <th>Tanggal</th>
                <th>Jam Sewa</th>
                @if (auth()->check() && auth()->user()->hasRole('admin', 'pengguna'))
                    <th>Aksi</th>
                @endif
            </tr>
            @forelse ($pesanan as $p)
                <tr>
                    <td>{{ $p->nama_penyewa }}</td>
                    <td>{{ $p->lapangan->nama_lapangan ?? '-' }}</td>
                    <td>{{ $p->tanggal_sewa?->format('d/m/Y') ?? '-' }}</td>
                    <td>{{ $p->rentang_jam }}</td>
                    @if (auth()->check() && auth()->user()->hasRole('admin', 'pengguna'))
                        <td>
                            @can('update', $p)
                                <a href="{{ route('pesanan.edit', $p) }}" class="aksi aksi-edit">Edit</a>
                            @endcan
                            @can('delete', $p)
                                <form action="{{ route('pesanan.destroy', $p) }}" method="POST" class="inline"
                                      onsubmit="return confirm('Yakin hapus pesanan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="aksi aksi-hapus">Hapus</button>
                                </form>
                            @endcan
                        </td>
                    @endif
                </tr>
            @empty
                <tr>
                    <td colspan="{{ auth()->check() && auth()->user()->hasRole('admin', 'pengguna') ? 5 : 4 }}">Belum ada pesanan.</td>
                </tr>
            @endforelse
        </table>
    </div>

    <div class="kotak tengah">
        <p class="pengantar">Lapangannya berkualitas, bersih, dan nyaman buat main. Yuk, tunggu apa lagi? Pesan sekarang sebelum kehabisan!</p>
        <a href="{{ route('pesanan.create') }}" class="tombol">Pesan Sekarang</a>
    </div>
@endsection