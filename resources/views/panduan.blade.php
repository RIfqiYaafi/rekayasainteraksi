@extends('layouts.app')

@section('content')
<section class="panduan">
    <h2>Panduan Video</h2>
    <p>Tonton video panduan berikut untuk menggunakan website desa.</p>

    <div class="video-box">
        <video controls width="100%">
            <source src="{{ asset('videos/tutorial.mp4') }}" type="video/mp4">
            Browser Anda tidak mendukung video tag.
        </video>
    </div>
</section>
@endsection
