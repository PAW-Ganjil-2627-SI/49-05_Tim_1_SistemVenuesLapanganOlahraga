@extends('layouts.app')

@section('title', 'Edit Perlengkapan')
@section('lebar', 'kecil')

@section('content')
    <h2>Edit Perlengkapan</h2>

    <form action="{{ route('peralatan.update', $peralatan) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Nama Alat:</label><br>
        <input type="text" name="nama_alat" value="{{ old('nama_alat', $peralatan->nama_alat) }}" required><br><br>

        <label>Kategori:</label><br>
        <select name="kategori" required>
            @foreach (\App\Models\Peralatan::KATEGORI as $k)
                <option value="{{ $k }}" @selected(old('kategori', $peralatan->kategori) == $k)>{{ $k }}</option>
            @endforeach
        </select><br><br>

        <label>Tarif Sewa (Rp / jam):</label><br>
            @can('ubahTarif', $peralatan)
                <input type="number" name="tarif_sewa" min="0" value="{{ old('tarif_sewa', $peralatan->tarif_sewa) }}" required><br><br>
            @else
                <input type="text" value="Rp{{ number_format($peralatan->tarif_sewa, 0, ',', '.') }} / jam" disabled>
                <small>Hanya admin yang dapat mengubah tarif.</small><br><br>
@endcan