@extends('layouts.lapangan')

@section('title', 'Rekap Pesanan')

@section('content')
    <div class="header">
        <h1>Rekap Pesanan</h1>
        <p>Jumlah pesanan pada setiap lapangan (khusus admin)</p>
    </div>

    <div class="kotak">
        <table class="tabel">
            <tr>
                <th>Nama Lapangan</th>
                <th>Jumlah Pesanan</th>
            </tr>
            @forelse ($rekap as $r)
                <tr>
                    <td>{{ $r->nama_lapangan }}</td>
                    <td>{{ $r->pesanan_count }}</td>
                </tr>
            @empty
                <tr><td colspan="2">Belum ada data lapangan.</td></tr>
            @endforelse
        </table>
    </div>
@endsection