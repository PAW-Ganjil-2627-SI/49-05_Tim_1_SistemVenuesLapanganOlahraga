<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/lapangan.css') }}">
    <link rel="stylesheet" href="{{ asset('css/navbar.css') }}">
    <title>@yield('title', 'Penyewaan Lapangan Olahraga')</title>
</head>
<body>
    @include('partials.navbar', ['lebar' => 920])

    @if (session('success'))
        <div class="alert alert-sukses">{{ session('success') }}</div>
    @endif

    @yield('content')
</body>
</html>