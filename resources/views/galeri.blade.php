@extends('menuUtama')

@section('content')
 <section class="my-5 text-center">
        <div class="container">
            <h3 class="fw-bold mb-4" style="color:#1d3596;">Galeri Foto Sekolah</h3>
            <div class="row g-3 justify-content-center">
                @foreach($galeris as $foto)
                    <div class="col-6 col-md-4 col-lg-3">
                        <div class="card border-0 shadow-sm overflow-hidden rounded-3 h-100">
                            <img src="{{ url($foto->file) }}" alt="{{ $foto->judul }}" title="{{ $foto->judul }}"
                                 class="img-fluid gallery-img" style="width:100%; height:220px; object-fit:cover;">
                            <div class="card-body text-center p-2">
                                <small class="text-dark fw-semibold">{{ $foto->judul }}</small>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
<footer class="text-white pt-5 pb-3 mt-5" style="background-color: #1d3596;">
    <div class="container">
        <div class="row">
            <div class="col-md-4 mb-4">
                <h5 class="fw-bold mb-3">Tentang SMK YPC</h5>
                <p>SMK YPC Tasikmalaya berkomitmen mencetak generasi muda yang siap belajar, siap berusaha, dan siap sukses.</p>
                <p class="mb-0">Jl. Raya Tasikmalaya No.123, Tasikmalaya, Jawa Barat</p>
                <p>Email: info@smkypc-tasikmalaya.sch.id | Telp: (0265) 123456</p>
            </div>
            <div class="col-md-4 mb-4">
                <h5 class="fw-bold mb-3">Navigasi Cepat</h5>
                <ul class="list-unstyled">
                    <li><a href="{{ route('home') }}" class="text-white text-decoration-none">Beranda</a></li>
                    <li><a href="{{ route('profil') }}" class="text-white text-decoration-none">Profil</a></li>
                    <li><a href="{{ route('galeri.publik') }}" class="text-white text-decoration-none">Galeri</a></li>
                    <li><a href="{{ route('ekstrakurikuler') }}" class="text-white text-decoration-none">Ekstrakurikuler</a></li>
                </ul>
            </div>
            <div class="col-md-4 mb-4">
                <h5 class="fw-bold mb-3">Ikuti Kami</h5>
                <div class="d-flex gap-3">
                    <a href="#" class="text-white fs-5"><i class="bi bi-facebook"></i></a>
                    <a href="#" class="text-white fs-5"><i class="bi bi-twitter"></i></a>
                    <a href="#" class="text-white fs-5"><i class="bi bi-instagram"></i></a>
                    <a href="#" class="text-white fs-5"><i class="bi bi-youtube"></i></a>
                </div>
                <p class="mt-3">&copy; {{ date('Y') }} SMK YPC Tasikmalaya. All Rights Reserved.</p>
            </div>
        </div>
    </div>
</footer>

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
