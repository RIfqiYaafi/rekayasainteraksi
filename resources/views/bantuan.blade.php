@extends('layouts.app')

@section('content')
<section class="bantuan">
    <h2>Layanan Bantuan</h2>
    <p>Kami siap membantu Anda melalui layanan Customer Service Desa Bomo.</p>

    <form class="chat-form">
        <label for="pesan">Ketik pertanyaan Anda:</label>
        <input type="text" id="pesan" name="pesan" placeholder="Tuliskan pertanyaan di sini...">
        <button type="submit">Kirim</button>
    </form>

    <div class="rating">
        <p>Bagaimana pengalaman Anda dengan layanan kami?</p>
        ⭐⭐⭐⭐⭐
    </div>
</section>
@endsection
