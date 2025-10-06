@extends('menuUtama')

@section('content')
<div class="container py-5">
    <h2 class="text-center mb-4 text-primary">Galeri Kegiatan SMK YPC Tasikmalaya</h2>

    <div class="gallery-wrapper">
    <div class="gallery">
        @foreach($galeris as $foto)
            <img src="{{ url($foto->file) }}" 
                 alt="{{ $foto->judul }}" 
                 title="{{ $foto->judul }}">
        @endforeach

        @foreach($galeris as $foto)
            <img src="{{ url($foto->file) }}" 
                 alt="{{ $foto->judul }}" 
                 title="{{ $foto->judul }}">
        @endforeach
    </div>
    </div>
</div>

<style>
    .gallery-wrapper {
        overflow: hidden;
        white-space: nowrap;
        position: relative;
        background: #f8f9fa;
        padding: 15px 0;
        border-radius: 10px;
    }

    .gallery {
        display: inline-block;
        animation: marquee 20s linear infinite;
    }

    .gallery img {
    height: auto;
    width: 18%;
    margin: 0 20px;
    border-radius: 10px;
    object-fit: cover;
    }

    @media (max-width: 768px) {
        .gallery img {
            height: 180px;
            width: 250px;
        }
    }

    @media (max-width: 480px) {
        .gallery img {
            height: 120px;
            width: 180px;
        }
    }

    /* Pause animasi saat hover */
    .gallery-wrapper:hover .gallery {
        animation-play-state: paused;
    }

    @keyframes marquee {
        0%   { transform: translateX(0%); }
        100% { transform: translateX(-50%); }
    }
</style>
@endsection
