@extends('layouts.app')

@section('title', 'Login')
@section('judul', 'Sewa Lapangan Olahraga')
@section('subjudul', 'Masuk terlebih dahulu untuk menyewa lapangan')
@section('lebar', 'kecil')

@section('content')
    <h2>Login</h2>

    <form action="{{ route('login.proses') }}" method="POST">
        @csrf

        <label>Username:</label><br>
        <input type="text" name="username" value="{{ old('username') }}" required autofocus><br><br>

        <label>Password:</label><br>
        <input type="password" name="password" required><br><br>

        <label>
            <input type="checkbox" name="remember" style="width:auto;"> Ingat saya
        </label><br><br>

        <button type="submit">Masuk</button>
    </form>
@endsection