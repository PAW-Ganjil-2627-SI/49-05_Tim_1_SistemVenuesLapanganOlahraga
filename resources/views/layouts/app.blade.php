<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Rental Alat Olahraga')</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
<div class="wrapper @yield('lebar')">

    <nav class="navbar">
        <a href="{{ route('home') }}" @class(['active' => request()->routeIs('home')])>Lapangan</a>
        <a href="{{ route('cuaca') }}" @class(['active' => request()->routeIs('cuaca')])>Cuaca</a>
        <a href="{{ route('peralatan.index') }}" @class(['active' => request()->routeIs('peralatan.index')])>Peralatan</a>

        @can('kelola-pengguna')
            <a href="{{ route('pengguna.index') }}" @class(['active' => request()->routeIs('pengguna.index')])>Pengguna</a>
        @endcan

        @auth
            <span class="badge">{{ ucfirst(Auth::user()->role) }}</span>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="link-btn">Logout ({{ Auth::user()->username }})</button>
            </form>
        @else
            <a href="{{ route('login') }}" @class(['active' => request()->routeIs('login')])>Login</a>
        @endauth
    </nav>

    <header class="banner">
        <h1>Rental Alat Olahraga</h1>
        <p>@yield('subjudul', 'Sewa perlengkapan olahraga favoritmu dengan mudah')</p>
    </header>

    @if (session('success'))
        <div class="alert alert-sukses">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-error">{{ $errors->first() }}</div>
    @endif

    <main class="card">
        @yield('content')
    </main>

</div>
</body>
</html>