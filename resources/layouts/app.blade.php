<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Desa Bomo</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <header class="header">
        <img src="{{ asset('images/logo.png') }}" alt="Logo Desa" class="logo">
        <h1>Desa Bomo - Kabupaten Banyuwangi</h1>
    </header>

    <main class="main">
        @yield('content')
    </main>

    <nav class="bottom-nav">
        <a href="{{ route('home') }}">🏠</a>
        <a href="{{ route('berita') }}">📰</a>
        <a href="{{ route('bantuan') }}">💬</a>
        <a href="{{ route('panduan') }}">🎥</a>
        <a href="{{ route('aksesibilitas') }}">♿</a>
    </nav>
</body>
</html>
