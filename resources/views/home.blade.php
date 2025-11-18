@extends('layouts.app')

@section('content')
<section class="home">
    <h2>Selamat Datang di Website Desa Bomo</h2>
    <p>Website resmi Desa Bomo, Kabupaten Banyuwangi.</p>

    <div class="menu-grid">
        <a href="{{ route('profil') }}" class="menu-item">Profil Desa</a>
        <a href="{{ route('infografis') }}" class="menu-item">Infografis</a>
    </div>

    <img src="{{ asset('images/logo.png') }}" alt="Logo Desa" class="home-logo">
</section>
@endsection
