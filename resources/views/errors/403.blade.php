@extends('layouts.app')

@section('title', '403 - Akses Ditolak')
@section('lebar', 'kecil')

@section('content')
    <div style="text-align:center;">
        <h1>403</h1>
        <p>{{ $exception->getMessage() ?: 'Anda tidak memiliki hak akses.' }}</p>
        <a class="btn" href="{{ route('peralatan.index') }}">Kembali ke Beranda</a>
    </div>
@endsection