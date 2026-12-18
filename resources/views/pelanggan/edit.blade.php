@extends('layouts.lapangan')

@section('title', 'Edit Member')

@section('content')
    <link rel="stylesheet" href="{{ asset('css/pelanggan.css') }}">

    <div class="header">
        <h1>Edit Member</h1>
        <p>Perbarui informasi pelanggan.</p>
    </div>

    <div class="kotak">
        @if ($errors->any())
            <div class="alert alert-error">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('pelanggan.update', $pelanggan->id) }}" method="POST" class="form">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label>Nama</label>
                <input type="text" name="nama"
                       value="{{ old('nama', $pelanggan->nama) }}" required>
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email"
                       value="{{ old('email', $pelanggan->email) }}" required>
            </div>

            <div class="form-group">
                <label>No. Telepon</label>
                <input type="text" name="nomor"
                       value="{{ old('nomor', $pelanggan->nomor) }}" required>
            </div>

            <div class="form-group">
                <label>Level Member</label>
                <select name="levelmember" required>
                    <option value="Basic" @selected(old('levelmember', $pelanggan->levelmember) == 'Basic')>Basic</option>
                    <option value="Gold" @selected(old('levelmember', $pelanggan->levelmember) == 'Gold')>Gold</option>
                    <option value="VIP" @selected(old('levelmember', $pelanggan->levelmember) == 'VIP')>VIP</option>
                </select>
            </div>

            <button type="submit" class="tombol">Simpan Perubahan</button>
            <a href="{{ route('pelanggan.index') }}" class="link-kembali">
                &larr; Kembali ke Daftar Pelanggan
            </a>
        </form>
    </div>
@endsection