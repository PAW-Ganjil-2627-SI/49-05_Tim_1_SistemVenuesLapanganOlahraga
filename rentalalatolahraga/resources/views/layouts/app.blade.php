<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Rental Alat Olahraga')</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
<div class="container @yield('lebar')">

    <nav>
        <strong>Rental Alat Olahraga</strong>
        <div>
            <a href="{{ route('peralatan.index') }}">Beranda</a>
            @auth
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="link-btn">Logout ({{ Auth::user()->username }})</button>
                </form>
            @else
                <a href="{{ route('login') }}">Login</a>
            @endauth
        </div>
    </nav>
    <hr>

    @if (session('success'))
        <div class="alert alert-sukses">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-error">{{ $errors->first() }}</div>
    @endif

    @yield('content')

    @can('kelola-pengguna')
    <a href="{{ route('pengguna.index') }}">Pengguna</a>
    @endcan

</div>
</body>
</html>