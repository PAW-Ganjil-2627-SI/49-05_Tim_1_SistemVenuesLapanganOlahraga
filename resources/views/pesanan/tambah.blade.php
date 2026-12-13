@extends('layouts.app')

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
        <option value="">-- Pilih Lapangan --</option>

        @forelse ($daftar as $l)
            <option value="{{ $l->id_lapangan }}"
                @selected(old('id_lapangan') == $l->id_lapangan)>
                {{ $l->nama_lapangan }}
            </option>
        @empty
            <option value="" disabled>Belum ada lapangan tersedia</option>
        @endforelse
    </select>
</div>

            <div class="form-group form-centang">
                <input type="checkbox" id="setuju" required>
                <label for="setuju">Saya setuju dengan aturan penyewaan</label>
            </div>

            <button type="submit" class="tombol">Kirim Pesanan</button>
        </form>

        <div class="tengah">
        <a href="{{ route('pesanan.index') }}" class="link-kembali">&larr; Kembali ke daftar pesanan</a>
        </div>
    </div>
@endsection