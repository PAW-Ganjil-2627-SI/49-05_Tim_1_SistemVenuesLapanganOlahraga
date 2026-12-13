<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/lapangan.css') }}">
    <title>@yield('title', 'Penyewaan Lapangan Olahraga')</title>
</head>
<body>
    @include('layouts.partials.nav')

    @if (session('success'))
        <div class="alert alert-sukses">{{ session('success') }}</div>
    @endif

    @yield('content')
</body>
</html>