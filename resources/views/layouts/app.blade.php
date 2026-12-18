<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Rental Alat Olahraga')</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/navbar.css') }}">
</head>
<body>

@include('partials.navbar', ['lebar' => 920, 'atas' => true])

<div class="wrapper @yield('lebar')">

    <header class="banner">
        <h1>@yield('judul', 'Rental Alat Olahraga')</h1>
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