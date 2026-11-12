@extends('layouts.app')

@section('title', 'Login')

@section('content')
    <div class="header">
        <h1>Login Admin</h1>
        <p>Masuk untuk mengubah atau menghapus pesanan</p>
    </div>

    <div class="kotak">
        <form class="form" action="{{ route('login.proses') }}" method="POST">
            @csrf
            <h2>Login</h2>

            @if ($errors->any())
                <div class="alert alert-error" style="margin-left:0;margin-right:0;">{{ $errors->first() }}</div>
            @endif

            <div class="form-group">
                <label for="username">Username:</label>
                <input type="text" id="username" name="username" value="{{ old('username') }}" required autofocus>
            </div>

            <div class="form-group">
                <label for="password">Password:</label>
                <input type="password" id="password" name="password" required>
            </div>

            <div class="form-group form-centang">
                <input type="checkbox" id="remember" name="remember">
                <label for="remember">Ingat saya</label>
            </div>

            <button type="submit" class="tombol">Masuk</button>
        </form>
    </div>
@endsection