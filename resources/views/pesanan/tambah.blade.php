@extends('layouts.lapangan')

@section('title', 'Formulir Penyewaan Lapangan')

@section('content')
    <div class="header">
        <h1>Formulir Penyewaan Lapangan</h1>
        <p>Isi data di bawah ini untuk memesan lapangan</p>
    </div>

    <div class="kotak">
        <form class="form" action="{{ route('pesanan.store') }}" method="POST">
            @csrf
            <h2>Isi form berikut:</h2>

            @if ($errors->any())
                <div class="alert alert-error" style="margin-left:0;margin-right:0;">{{ $errors->first() }}</div>
            @endif

            <div class="form-group">
                <label for="nama">Nama Anda:</label>
                <input type="text" id="nama" name="nama_penyewa" value="{{ old('nama_penyewa') }}"
                       placeholder="Contoh: Raffi Arka Pradiva" required>
            </div>

            <div class="form-group">
                <label for="lapangan">Sewa Lapangan:</label>
                <select id="lapangan" name="id_lapangan" required>
                    @foreach ($daftar as $l)
                        <option value="{{ $l->id_lapangan }}" @selected(old('id_lapangan') == $l->id_lapangan)>
                            {{ $l->nama_lapangan }} - Rp {{ number_format($l->harga_per_jam, 0, ',', '.') }}/jam
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="tanggal">Tanggal Sewa:</label>
                <input type="date" id="tanggal" name="tanggal_sewa" value="{{ old('tanggal_sewa') }}"
                       min="{{ date('Y-m-d') }}" required>
            </div>

            <div class="form-baris">
                <div class="form-group">
                    <label for="jam_mulai">Jam Mulai:</label>
                    <input type="time" id="jam_mulai" name="jam_mulai" value="{{ old('jam_mulai') }}" required>
                </div>

                <div class="form-group">
                    <label for="jam_selesai">Jam Selesai:</label>
                    <input type="time" id="jam_selesai" name="jam_selesai" value="{{ old('jam_selesai') }}" required>
                </div>
            </div>

            <div class="form-group form-centang">
                <input type="checkbox" id="setuju" required>
                <label for="setuju">Saya setuju dengan aturan penyewaan</label>
            </div>

            <button type="submit" class="tombol">Kirim Pesanan</button>
        </form>

        <div class="tengah">
            <a href="{{ route('home') }}" class="link-kembali">&larr; Kembali ke daftar lapangan</a>
        </div>
    </div>
@endsection