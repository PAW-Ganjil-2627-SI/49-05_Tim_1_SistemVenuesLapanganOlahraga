@extends('layouts.lapangan')

@section('title', 'Tambah Member')

@section('content')
    <link rel="stylesheet" href="{{ asset('css/pelanggan.css') }}">

    <div class="header">
        <h1>Tambah Member Baru</h1>
        <p>Masukkan informasi pelanggan.</p>
    </div>

    <div class="kotak">
        @if ($errors->any())
            <div class="alert alert-error">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('pelanggan.simpan') }}" method="POST" class="form">
            @csrf

            <div class="form-group">
                <label>Nama</label>
                <input type="text" name="nama" value="{{ old('nama') }}" required>
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required>
            </div>

            <div class="form-group">
                <label>No. Telepon</label>
                <input type="text" name="nomor" value="{{ old('nomor') }}" required>
            </div>

            <div class="form-group">
                <label>Level Member</label>
                <select name="levelmember" required>
                    <option value="">Pilih level member</option>
                    <option value="Basic" @selected(old('levelmember') == 'Basic')>Basic</option>
                    <option value="Gold" @selected(old('levelmember') == 'Gold')>Gold</option>
                    <option value="VIP" @selected(old('levelmember') == 'VIP')>VIP</option>
                </select>
            </div>

            <button type="submit" class="tombol">Simpan</button>
            <a href="{{ route('pelanggan.index') }}" class="link-kembali">
                &larr; Kembali ke Daftar Pelanggan
            </a>
        </form>
    </div>
@endsection