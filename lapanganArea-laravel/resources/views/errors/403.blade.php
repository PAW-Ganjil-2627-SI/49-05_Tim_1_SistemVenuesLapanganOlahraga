@extends('layouts.app')

@section('title', '403 - Akses Ditolak')

@section('content')
    <div class="header">
        <h1>403</h1>
        <p>{{ $exception->getMessage() ?: 'Anda tidak memiliki hak akses.' }}</p>
    </div>

    <div class="kotak tengah">
        <a href="{{ route('home') }}" class="tombol">Kembali ke Beranda</a>
    </div>
@endsection