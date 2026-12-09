<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/lapangan.css') }}">
    <title>@yield('title', 'Penyewaan Lapangan Olahraga')</title>
</head>
<body>
    <nav class="navbar">
        <a href="{{ route('cuaca') }}" @class(['active' => request()->is('cuaca')])>Cuaca</a>

        <a href="{{ url('/') }}" @class(['active' => request()->is('/')])>Beranda</a>

        <a href="{{ route('peralatan.index') }}" @class(['active' => request()->routeIs('peralatan.*')])>Peralatan</a>

        @can('lihat-rekap')
            <a href="{{ route('pesanan.rekap') }}" @class(['active' => request()->is('pesanan/rekap')])>Rekap Pesanan</a>
        @endcan

        @auth
            <span class="badge">{{ ucfirst(Auth::user()->role) }}</span>
            <form action="{{ url('/logout') }}" method="POST" class="inline">
                @csrf
                <button type="submit">Logout ({{ Auth::user()->username }})</button>
            </form>
        @else
            <a href="{{ url('/login') }}" @class(['active' => request()->is('login')])>Login</a>
        @endauth
    </nav>

    @if (session('success'))
        <div class="alert alert-sukses">{{ session('success') }}</div>
    @endif

    @yield('content')
</body>
</html>