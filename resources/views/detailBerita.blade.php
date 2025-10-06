@extends('menuUtama')

@section('content')
<div class="container py-5">

    <!-- Gambar Berita -->
    <div class="text-center mb-4">
        <img src="{{ asset('storage/'.$berita->gambar) }}" 
             class="berita-img img-fluid shadow-sm rounded" 
             alt="{{ $berita->judul }}">
    </div>

    <!-- Judul dan Tanggal -->
    <div class="mb-4 text-center">
        <h2 class="fw-bold mb-2">{{ $berita->judul }}</h2>
        <p class="text-muted mb-0">
            Dipublikasikan pada: {{ $berita->created_at->format('d M Y') }}
        </p>
    </div>

    <!-- Deskripsi Berita -->
    <div class="card border-0 shadow-sm p-4 mb-4">
        <p class="mb-0 text-justify">
            {!! nl2br(e($berita->isi)) !!}
        </p>
    </div>

    <!-- Tombol Kembali -->
    <div class="text-center">
        <a href="{{ route('home') }}" class="btn btn-primary">
            <i class="bi bi-arrow-left"></i> Kembali ke Beranda
        </a>
    </div>

</div>

<!-- Style khusus gambar berita -->
<style>
    .berita-img {
        object-fit: cover;   /* tetap proporsional */
        border-radius: 10px; /* sudut membulat */
    }
</style>
@endsection
