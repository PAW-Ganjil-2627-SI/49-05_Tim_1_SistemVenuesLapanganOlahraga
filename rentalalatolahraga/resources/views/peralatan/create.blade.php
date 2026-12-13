@extends('layouts.app')

@section('title', 'Tambah Perlengkapan')
@section('lebar', 'kecil')

@section('content')
    <h2>Tambah Perlengkapan</h2>

    <form action="{{ route('peralatan.store') }}" method="POST">
        @csrf

        <label>Nama Alat:</label><br>
        <input type="text" name="nama_alat" value="{{ old('nama_alat') }}" required><br><br>

        <label>Kategori:</label><br>
        <select name="kategori" required>
            @foreach (\App\Models\Peralatan::KATEGORI as $k)
                <option value="{{ $k }}" @selected(old('kategori') == $k)>{{ $k }}</option>
            @endforeach
        </select><br><br>

        <label>Tarif Sewa (Rp / jam):</label><br>
        <input type="number" name="tarif_sewa" min="0" value="{{ old('tarif_sewa') }}" required><br><br>

        <div class="baris-tombol">
            <button type="submit">Simpan</button>
            <a class="btn" href="{{ route('peralatan.index') }}">Kembali</a>
        </div>
    </form>
@endsection