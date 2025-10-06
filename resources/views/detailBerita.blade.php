@extends('menuUtama')

@section('content')
<div class="container py-5">
    <img src="{{ asset('storage/'.$berita->gambar) }}" 
            class="card-img-top berita-img" 
            alt="{{ $berita->judul }}">

    <div class="card-body p-4">
        <h2 class="fw-bold mb-3">{{ $berita->judul }}</h2>
        <p class="text-muted mb-3">
            Dipublikasikan pada: {{ $berita->created_at->format('d M Y') }}
        </p>
        <p style="text-align: justify;">
            {!! nl2br(e($berita->deskripsi)) !!}
        </p>
    </div>

    <div class="mt-4">
        <a href="{{ route('home') }}" class="btn btn-primary">
            <i class="bi bi-arrow-left"></i> Kembali ke Beranda
        </a>
    </div>

</div>

<!-- Style khusus untuk gambar berita -->
<style>
    .berita-img {
        width: 20%;           
        max-height: auto;     
        object-fit: cover;   
        border-radius: 5px 5px 0 0;
    }
</style>
@endsection
