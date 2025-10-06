@extends('menuUtama')
@section('content-class', 'no-padding')
@section('content')

<!-- Hero Carousel dengan Animasi -->
<div id="heroCarousel" class="carousel slide carousel-fade banner-hero" data-bs-ride="carousel">
    <div class="carousel-indicators">
        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active"></button>
        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1"></button>
        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2"></button>
        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="3"></button>
    </div>

    <div class="carousel-inner">
        <div class="carousel-item active">
            <img src="{{ asset('assets/image/banner.jpg') }}" 
                class="d-block w-100" 
                style="height:500px;object-fit:cover; border-radius:0 !important;" 
                alt="Banner 1">
            <div class="carousel-caption d-flex flex-column justify-content-center align-items-center">
                <h1 class="fw-bold">Selamat Datang di SMK YPC Tasikmalaya</h1>
                <p class="fs-5">Siap Belajar, Siap Berusaha, Siap Sukses</p>
                <a href="{{ route('profil') }}" class="btn btn-primary btn-lg">Pelajari Lebih Lanjut</a>
            </div>
        </div>
        <!-- carousel-item lain -->
    </div>

    <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
    </button>
</div>

<!-- Konten Halaman -->
<div class="py-4 px-3" style="background-color: #f0f2f5; min-height: 100vh;">

    <!-- Sambutan Kepala Sekolah -->
    <div class="row align-items-center mb-5">
        <div class="col-md-3 text-center">
            <img src="{{ asset('storage/'.$profil->foto_kepala_sekolah) }}" 
                class="rounded-circle shadow-sm" 
                alt="{{ $profil->nama_kepala_sekolah }}" 
                style="width: 180px; height: 180px; object-fit: cover;">
            <h5 class="mt-3 fw-bold">{{ $profil->nama_kepala_sekolah }}</h5>
            <p class="text-muted mb-0">Kepala Sekolah</p>
        </div>
        <div class="col-md-9">
            <div class="card border-0 shadow-sm p-4">
                <h4 class="fw-semibold mb-3" style="color:#1d3596;">Sambutan Kepala Sekolah</h4>
                <p class="mb-0" style="text-align: justify;">{!! $profil->deskripsi !!}</p>
            </div>
        </div>
    </div>

    <!-- Statistik Guru & Siswa -->
    <div class="row mb-4 g-3"> 
        <div class="col-md-6">
            <div class="card border-0 shadow-sm text-white" style="background-color: #1d3596;">
                <div class="card-body text-center py-4">
                    <h5 class="card-title fs-5 fw-semibold">Jumlah Guru</h5>
                    <h2 class="display-4 fw-bold">{{ $gurus->count() }}</h2>
                    <p class="card-text">Guru aktif di sekolah.</p>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card border-0 shadow-sm text-white" style="background-color: #1d3596;">
                <div class="card-body text-center py-4">
                    <h5 class="card-title fs-5 fw-semibold">Jumlah Siswa</h5>
                    <h2 class="display-4 fw-bold">{{ $siswas->count() }}</h2>
                    <p class="card-text">Siswa aktif di sekolah.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- ✅ Berita Kegiatan Sekolah (diperbaiki bisa diklik) -->
    <h4 class="mb-3 fw-semibold" style="color:#1d3596;">Berita Kegiatan Sekolah</h4>
    <div id="beritaCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="4000">
        <div class="carousel-inner">
            @php
                $chunks = $beritas->chunk(4);
            @endphp

            @foreach($chunks as $chunkIndex => $chunk)
            <div class="carousel-item {{ $chunkIndex == 0 ? 'active' : '' }}">
                <div class="row gx-4">
                    @foreach($chunk as $berita)
                    <div class="col-3">
                        <div class="card h-100 border-0 shadow-sm hover-scale" style="overflow: hidden; position: relative; z-index: 1;">
                            <a href="{{ route('detailBerita', $berita->id_berita) }}" 
                               class="stretched-link text-decoration-none text-dark" 
                               style="z-index: 5; position: relative;">
                                <img src="{{ asset('storage/'.$berita->gambar) }}" 
                                    class="card-img-top img-card" 
                                    alt="{{ $berita->judul }}" 
                                    style="object-fit: cover; height: 160px;">
                                <div class="card-body p-2">
                                    <h6 class="card-title fw-bold mb-1">{{ $berita->judul }}</h6>
                                    <p class="card-text text-muted mb-0">{{ Str::limit($berita->deskripsi, 80) }}</p>
                                </div>
                            </a>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endforeach
        </div>

        <!-- Controls -->
        <button class="carousel-control-prev" type="button" data-bs-target="#beritaCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#beritaCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>
    </div>

    <!-- Galeri Foto -->
    <h4 class="mb-3 fw-semibold" style="color:#1d3596;">Galeri Foto</h4>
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

    <!-- Ekstrakurikuler -->
    <h4 class="mb-3 fw-semibold" style="color:#1d3596;">Ekstrakurikuler</h4>
    <div class="row mb-4 g-3">
        @foreach($ekskuls as $ekskul)
        <div class="col-md-4">
            <img src="{{ asset('storage/'.$ekskul->gambar) }}" class="card-img-top img-card" alt="{{ $ekskul->nama_eskul }}">
            <div class="card-body">
                <h5 class="card-title fw-bold">{{ $ekskul->nama_eskul }}</h5>
                <p class="card-text">{{ Str::limit($ekskul->deskripsi, 80) }}</p>
                <p class="text-muted mb-0">Pembina: {{ $ekskul->pembina }}</p>
                <p class="text-muted mb-0">Jadwal: {{ $ekskul->jadwal_latihan }}</p>
            </div>
        </div>
        @endforeach
    </div>

</div>

<!-- Footer Modern -->
<footer class="text-white pt-5 pb-3 mt-5" style="background-color: #1d3596;">
    <div class="container">
        <div class="row">

            <!-- Tentang Sekolah -->
            <div class="col-md-4 mb-4">
                <h5 class="fw-bold mb-3">Tentang SMK YPC</h5>
                <p style="font-size: 14px;">
                    SMK YPC Tasikmalaya berkomitmen mencetak generasi muda yang siap belajar, siap berusaha, dan siap sukses.
                </p>
                <p class="mb-0" style="font-size: 14px;">Jl. Raya Tasikmalaya No.123, Tasikmalaya, Jawa Barat</p>
                <p style="font-size: 14px;">Email: info@smkypc-tasikmalaya.sch.id | Telp: (0265) 123456</p>
            </div>

            <!-- Navigasi Cepat -->
            <div class="col-md-4 mb-4">
                <h5 class="fw-bold mb-3">Navigasi Cepat</h5>
                <ul class="list-unstyled" style="font-size: 14px;">
                    <li><a href="{{ route('home') }}" class="text-white text-decoration-none">Beranda</a></li>
                    <li><a href="{{ route('profil') }}" class="text-white text-decoration-none">Profil</a></li>
                    <li><a href="{{ route('galeri.publik') }}" class="text-white text-decoration-none">Galeri</a></li>
                    <li><a href="{{ route('ekstrakurikuler') }}" class="text-white text-decoration-none">Ekstrakurikuler</a></li>
                </ul>
            </div>

            <!-- Sosial Media -->
            <div class="col-md-4 mb-4">
                <h5 class="fw-bold mb-3">Ikuti Kami</h5>
                <div class="d-flex gap-3">
                    <a href="#" class="text-white fs-5"><i class="bi bi-facebook"></i></a>
                    <a href="#" class="text-white fs-5"><i class="bi bi-twitter"></i></a>
                    <a href="#" class="text-white fs-5"><i class="bi bi-instagram"></i></a>
                    <a href="#" class="text-white fs-5"><i class="bi bi-youtube"></i></a>
                </div>
                <p class="mt-3" style="font-size: 14px;">&copy; {{ date('Y') }} SMK YPC Tasikmalaya. All Rights Reserved.</p>
            </div>

        </div>
    </div>
</footer>

<!-- Animate.css -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

<style>
.hover-scale {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.hover-scale:hover {
    transform: translateY(-5px) scale(1.03);
    box-shadow: 0 10px 20px rgba(0,0,0,0.15);
}
.carousel-caption {
    top: 50%;
    transform: translateY(-50%);
    text-shadow: 0 3px 6px rgba(0,0,0,0.6);
}
.carousel-caption h1 { font-size: 3rem; }
.carousel-caption p { font-size: 1.25rem; }
footer a:hover { text-decoration: underline; }

.carousel,
.carousel img,
.carousel-inner,
.carousel-item img {
    border-radius: 0 !important;
}

.img-card {
    width: 100%;
    height: auto;
    object-fit: cover;
    background-color: #f8f9fa;
}

/* ✅ Fix agar link berita bisa diklik */
#beritaCarousel a {
    position: relative;
    z-index: 5;
    display: block;
}

#beritaCarousel .card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

#beritaCarousel .card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.15);
}

.carousel-item {
    position: relative;
    z-index: 1;
}

/* Galeri berjalan */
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
    width: 10%;
    margin: 0 20px;
    border-radius: 10px;
    object-fit: cover;
}
@media (max-width: 768px) {
    .gallery img { height: 180px; width: 250px; }
}
@media (max-width: 480px) {
    .gallery img { height: 120px; width: 180px; }
}
.gallery-wrapper:hover .gallery {
    animation-play-state: paused;
}
@keyframes marquee {
    0% { transform: translateX(0%); }
    100% { transform: translateX(-50%); }
}
</style>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@endsection
