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

            <div class="form-group">
                <label for="nama">Nama Anda:</label>
                <input type="text" id="nama" name="nama_penyewa"
                       value="{{ old('nama_penyewa', $pesanan->nama_penyewa) }}" required>
            </div>

            <div class="form-group">
                <label for="lapangan">Sewa Lapangan:</label>
                @can('updateLapangan', $pesanan)
                    <select id="lapangan" name="id_lapangan" required>
                        @foreach ($daftar as $l)
                            <option value="{{ $l->id_lapangan }}"
                                @selected(old('id_lapangan', $pesanan->id_lapangan) == $l->id_lapangan)>
                                {{ $l->nama_lapangan }}
                            </option>
                        @endforeach
                    </select>
                @else
                    <input type="text" value="{{ $pesanan->lapangan->nama_lapangan ?? '-' }}" disabled>
                    <small>Hanya admin yang dapat mengganti lapangan.</small>
                @endcan
            </div>

            <button type="submit" class="tombol">Simpan Perubahan</button>
        </form>

        <div class="tengah">
            <a href="{{ route('home') }}" class="link-kembali">&larr; Kembali ke daftar lapangan</a>
        </div>
    </div>
@endsection