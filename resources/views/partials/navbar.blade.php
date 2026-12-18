{{-- Navigasi utama: dipakai bersama oleh layouts.app dan layouts.lapangan --}}
@php
    $navUser = auth()->user();

    $navMenu = [
        ['Lapangan',  route('home'),            ['home', 'pesanan.create', 'pesanan.edit']],
        ['Peralatan', route('peralatan.index'), ['peralatan.*']],
        ['Pelanggan', route('pelanggan.index'), ['pelanggan.*']],
        ['Cuaca',     route('cuaca'),           ['cuaca']],
    ];

    if ($navUser?->can('lihat-rekap')) {
        $navMenu[] = ['Data Pesanan', route('pesanan.rekap'), ['pesanan.rekap']];
    }

    if ($navUser?->can('kelola-pengguna')) {
        $navMenu[] = ['Pengguna', route('pengguna.index'), ['pengguna.*']];
    }
@endphp

<nav @class(['nav-utama', 'nav-atas' => $atas ?? false])
     style="--nav-lebar: {{ $lebar ?? 800 }}px"
     aria-label="Navigasi utama">

    <a class="nav-merek" href="{{ route('home') }}">LapanganArea</a>

    <ul class="nav-menu">
        @foreach ($navMenu as [$navLabel, $navUrl, $navRute])
            @php $navAktif = request()->routeIs(...$navRute); @endphp
            <li>
                <a href="{{ $navUrl }}"
                   @class(['aktif' => $navAktif])
                   @if ($navAktif) aria-current="page" @endif>{{ $navLabel }}</a>
            </li>
        @endforeach
    </ul>

    <div class="nav-akun">
        @auth
            <span class="nav-peran">{{ ucfirst(Auth::user()->role) }}</span>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit">Logout ({{ Auth::user()->username }})</button>
            </form>
        @else
            <a href="{{ route('login') }}" @class(['aktif' => request()->routeIs('login')])>Login</a>
        @endauth
    </div>
</nav>