@extends('layouts.lapangan')

@section('title', 'Edit Pesanan')

@section('content')
    <div class="header">
        <h1>Edit Pesanan</h1>
        <p>Ubah data pesanan lalu simpan</p>
    </div>

    <div class="kotak">
        <form class="form" action="{{ route('pesanan.update', $pesanan) }}" method="POST">
            @csrf
            @method('PUT')
            <h2>Ubah data berikut:</h2>

            @if ($errors->any())
                <div class="alert alert-error" style="margin-left:0;margin-right:0;">{{ $errors->first() }}</div>
            @endif

            @php($admin = auth()->user()->can('updateLapangan', $pesanan))

            <div class="form-group">
                <label for="nama">Nama Anda:</label>
                <input type="text" id="nama" name="nama_penyewa"
                       value="{{ old('nama_penyewa', $pesanan->nama_penyewa) }}" required>
            </div>

            <div class="form-group">
                <label for="lapangan">Sewa Lapangan:</label>
                @if ($admin)
                    <select id="lapangan" name="id_lapangan" required>
                        @foreach ($daftar as $l)
                            <option value="{{ $l->id_lapangan }}"
                                @selected(old('id_lapangan', $pesanan->id_lapangan) == $l->id_lapangan)>
                                {{ $l->nama_lapangan }} - Rp {{ number_format($l->harga_per_jam, 0, ',', '.') }}/jam
                            </option>
                        @endforeach
                    </select>
                @else
                    <input type="text" value="{{ $pesanan->lapangan->nama_lapangan ?? '-' }}" disabled>
                @endif
            </div>

            <div class="form-group">
                <label for="tanggal">Tanggal Sewa:</label>
                <input type="date" id="tanggal" name="tanggal_sewa"
                       value="{{ old('tanggal_sewa', $pesanan->tanggal_sewa?->format('Y-m-d')) }}"
                       @if ($admin) required @else disabled @endif>
            </div>

            <div class="form-baris">
                <div class="form-group">
                    <label for="jam_mulai">Jam Mulai:</label>
                    <input type="time" id="jam_mulai" name="jam_mulai"
                           value="{{ old('jam_mulai', substr($pesanan->jam_mulai ?? '', 0, 5)) }}"
                           @if ($admin) required @else disabled @endif>
                </div>

                <div class="form-group">
                    <label for="jam_selesai">Jam Selesai:</label>
                    <input type="time" id="jam_selesai" name="jam_selesai"
                           value="{{ old('jam_selesai', substr($pesanan->jam_selesai ?? '', 0, 5)) }}"
                           @if ($admin) required @else disabled @endif>
                </div>
            </div>

            <button type="submit" class="tombol">Simpan Perubahan</button>
        </form>

        <div class="tengah">
            <a href="{{ route('home') }}" class="link-kembali">&larr; Kembali ke daftar lapangan</a>
        </div>
    </div>
@endsection