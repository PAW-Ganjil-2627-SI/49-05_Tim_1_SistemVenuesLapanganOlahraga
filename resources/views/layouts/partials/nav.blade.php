{{-- Navigasi bersama untuk semua modul (lapangan, peralatan, pelanggan, cuaca, wilayah) --}}
<nav class="navbar">
    <a href="{{ route('home') }}" @class(['active' => request()->routeIs('home', 'pesanan.*')])>Lapangan</a>
    <a href="{{ route('peralatan.index') }}" @class(['active' => request()->routeIs('peralatan.*')])>Peralatan</a>
    <a href="{{ route('pelanggan.index') }}" @class(['active' => request()->routeIs('pelanggan.*')])>Pelanggan</a>
    <a href="{{ route('cuaca') }}" @class(['active' => request()->routeIs('cuaca')])>Cuaca</a>
    <a href="{{ route('wilayah.index') }}" @class(['active' => request()->routeIs('wilayah.*')])>Wilayah</a>

    @can('lihat-rekap')
        <a href="{{ route('pesanan.rekap') }}" @class(['active' => request()->routeIs('pesanan.rekap')])>Rekap Pesanan</a>
    @endcan

    @can('kelola-pengguna')
        <a href="{{ route('pengguna.index') }}" @class(['active' => request()->routeIs('pengguna.index')])>Pengguna</a>
    @endcan

    @auth
        <span class="badge">{{ ucfirst(Auth::user()->role) }}</span>
        <form action="{{ route('logout') }}" method="POST" class="inline">
            @csrf
            <button type="submit" class="link-btn">Logout ({{ Auth::user()->username }})</button>
        </form>
    @else
        <a href="{{ route('login') }}" @class(['active' => request()->routeIs('login')])>Login</a>
    @endauth
</nav>
