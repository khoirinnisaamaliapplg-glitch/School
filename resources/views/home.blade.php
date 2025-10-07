@extends('menuUtama')
@section('content-class', 'no-padding')
@section('content')

<!--  Hero Carousel -->
<div id="heroCarousel" class="carousel slide carousel-fade position-relative" data-bs-ride="carousel" data-bs-interval="4000" data-bs-pause="hover">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active"></button>
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1"></button>
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2"></button>
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="3"></button>
        </div>

        <div class="carousel-inner ">
            <div class="carousel-item active">
                <img src="{{ asset('assets/image/banner.jpg') }}" class="d-block w-100" style="height: 500px; object-fit: cover;" alt="Banner 1">
                <div class="carousel-caption d-flex flex-column justify-content-center align-items-center text-center text-white">
                    <div style="background-color: rgba(0, 0, 0, 0.5); display: inline-block; padding: 10px 20px; border-radius: 10px;">
                        <h1 class="fw-bold animate__animated animate__fadeInDown text-white mb-2">
                            Selamat Datang di<br> SMK YPC Tasikmalaya
                        </h1>
                        <p class="fs-5 animate__animated animate__fadeInUp animate__delay-1s text-white mb-0">
                            Siap Belajar, Siap Berusaha, Siap Sukses
                        </p>

                    <a href="{{ route('profil') }}" class="btn btn-primary btn-lg animate__animated animate__fadeInUp animate__delay-2s ">Pelajari Lebih Lanjut</a>
                    </div>

                </div>
            </div>

            <div class="carousel-item">
                <img src="{{ asset('assets/image/banner2.jpg') }}" class="d-block w-100" style="height: 500px; object-fit: cover;" alt="Banner 2">
                <div class="carousel-caption d-flex flex-column justify-content-center align-items-center text-center text-white">
                     <div style="background-color: rgba(0, 0, 0, 0.5); display: inline-block; padding: 15px 25px; border-radius: 10px;">
                        <h1 class="fw-bold animate__animated animate__fadeInDown">Lingkungan Belajar Modern</h1>
                         <p class="fs-5 animate__animated animate__fadeInUp animate__delay-1s">Fasilitas lengkap untuk mendukung prestasi siswa</p>
                         <a href="{{ route('galeri.publik') }}" class="btn btn-primary btn-lg animate__animated animate__fadeInUp animate__delay-2s">Lihat Galeri</a>
                    </div>

                </div>
            </div>

            <div class="carousel-item">
                <img src="{{ asset('assets/image/hariguru.jpg') }}" class="d-block w-100" style="height: 500px; object-fit: cover;" alt="Banner 3">
                <div class="carousel-caption d-flex flex-column justify-content-center align-items-center text-center text-white">

                    <div style="background-color: rgba(0, 0, 0, 0.5); display: inline-block; padding: 15px 25px; border-radius: 10px;">
                         <h1 class="fw-bold animate__animated animate__fadeInDown">Guru Profesional</h1>
                        <p class="fs-5 animate__animated animate__fadeInUp animate__delay-1s">Mendampingi siswa menuju prestasi terbaik</p>
                        <a href="{{ route('home') }}" class="btn btn-primary btn-lg animate__animated animate__fadeInUp animate__delay-2s">Beranda</a>
                    </div>

                </div>
            </div>

            <div class="carousel-item">
                <img src="{{ asset('assets/image/clorine.jpg') }}" class="d-block w-100" style="height: 500px; object-fit: cover;" alt="Banner 4">
                <div class="carousel-caption d-flex flex-column justify-content-center align-items-center text-center text-white">

                    <div style="background-color: rgba(0, 0, 0, 0.5); display: inline-block; padding: 15px 25px; border-radius: 10px;">
                        <h1 class="fw-bold animate__animated animate__fadeInDown">Ekstrakurikuler Beragam</h1>
                        <p class="fs-5 animate__animated animate__fadeInUp animate__delay-1s">Kembangkan bakat dan minat siswa</p>
                         <a href="{{ route('ekstrakurikuler') }}" class="btn btn-primary btn-lg animate__animated animate__fadeInUp animate__delay-2s">Lihat Ekstrakurikuler</a>
                    </div>


                </div>
            </div>
        </div>

        <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>
    </div>


<!--  Konten Halaman -->
<div class="py-5 px-3" style="background-color: #f0f2f5; min-height: 100vh;">

    <!--  Sambutan Kepala Sekolah -->
    <div class="row align-items-center mb-5">
        <div class="col-md-3 text-center">
            <img src="{{ asset('storage/'.$profil->foto_kepala_sekolah) }}"
                 alt="{{ $profil->nama_kepala_sekolah }}"
                 class="shadow-sm rounded"
                 style="width: 200px; height: 200px; object-fit: cover;">
            <h5 class="mt-3 fw-bold">{{ $profil->nama_kepala_sekolah }}</h5>
            <p class="text-muted mb-0">Kepala Sekolah</p>
        </div>
        <div class="col-md-9">
            <div class="card border-0 shadow-sm p-4">
                <h4 class="fw-semibold mb-3" style="color:#1d3596;">Sambutan Kepala Sekolah</h4>
                <p class="mb-0 text-justify">{!! $profil->deskripsi !!}</p>
            </div>
        </div>
    </div>

    <!-- Statistik Sekolah -->
    <h4 class="fw-semibold mb-4 text-center" style="color:#1d3596;">Statistik Sekolah</h4>
    <div class="row mb-5 g-4 justify-content-center">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm text-white text-center py-4" style="background-color: #1d3596;">
                <h5 class="fs-5 fw-semibold">Jumlah Guru</h5>
                <h2 class="display-4 fw-bold">{{ $gurus->count() }}</h2>
                <p>Guru aktif di sekolah.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm text-white text-center py-4" style="background-color: #1d3596;">
                <h5 class="fs-5 fw-semibold">Jumlah Siswa</h5>
                <h2 class="display-4 fw-bold">{{ $siswas->count() }}</h2>
                <p>Siswa aktif di sekolah.</p>
            </div>
        </div>
    </div>


    <!--  Berita Kegiatan Sekolah -->
    <section class="my-5 text-center">
        <div class="container">
            <h3 class="fw-bold mb-4" style="color:#1d3596;">Berita Kegiatan Sekolah</h3>

        <div id="beritaCarousel" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-inner">
            @php
                $chunks = $beritas->chunk(4);
            @endphp

            @foreach($chunks as $chunkIndex => $chunk)
                <div class="carousel-item {{ $chunkIndex == 0 ? 'active' : '' }}">
                    <div class="d-flex justify-content-center flex-wrap">
                        @foreach($chunk as $berita)
                            <div class="m-2" style="flex: 0 0 23%;">
                                <div class="card border-0 shadow-sm h-100 hover-scale overflow-hidden">
                                    <a href="{{ route('detailBerita', $berita->id_berita) }}" class="stretched-link text-decoration-none text-dark">
                                        <img src="{{ asset('storage/'.$berita->gambar) }}"
                                            class="card-img-top"
                                            alt="{{ $berita->judul }}"
                                            style="object-fit: cover; height: 180px;">
                                        <div class="card-body p-3">
                                            <h6 class="fw-bold mb-1">{{ $berita->judul }}</h6>
                                            <p class="text-muted small mb-0">{{ Str::limit($berita->deskripsi, 80) }}</p>
                                        </div>
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>

        <button class="carousel-control-prev" type="button" data-bs-target="#beritaCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#beritaCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>
    </div>
    </section>


    <!--  Galeri Foto -->
   <section class="my-5 text-center">
    <div class="container">
        <h3 class="fw-bold mb-4" style="color:#1d3596;">Galeri Foto Sekolah</h3>

        <div id="galeriCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="4000">
            <div class="carousel-inner">

                @php
                    $chunks = $galeris->take(6)->chunk(2);
                @endphp

                @foreach($chunks as $chunkIndex => $chunk)
                    <div class="carousel-item {{ $chunkIndex == 0 ? 'active' : '' }}">
                        <div class="row justify-content-center">
                            @foreach($chunk as $foto)
                                <div class="col-10 col-md-5 mb-3">
                                    <div class="card border-0 shadow-sm overflow-hidden rounded-3 h-100">
                                        <img src="{{ url($foto->file) }}"
                                             alt="{{ $foto->judul }}"
                                             title="{{ $foto->judul }}"
                                             class="d-block w-100"
                                             style="height: 300px; object-fit: cover;">
                                        <div class="card-body text-center p-2">
                                            <small class="text-dark fw-semibold">{{ $foto->judul }}</small>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach

            </div>

            <!-- Tombol navigasi -->
            <button class="carousel-control-prev" type="button" data-bs-target="#galeriCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon bg-dark rounded-circle p-2"></span>
                <span class="visually-hidden">Sebelumnya</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#galeriCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon bg-dark rounded-circle p-2"></span>
                <span class="visually-hidden">Selanjutnya</span>
            </button>
        </div>
    </div>
    </section>


    <!--  Ekstrakurikuler -->
    <section class="my-5 text-center">
        <div class="container">
            <h3 class="fw-bold mb-4" style="color:#1d3596;">Ekstrakurikuler</h3>
            <div class="row justify-content-center g-4">
                @foreach($ekskuls as $ekskul)
                    <div class="col-10 col-sm-6 col-md-4 col-lg-3">
                        <div class="card border-0 shadow-sm h-100 hover-scale">
                            <img src="{{ asset('storage/'.$ekskul->gambar) }}"
                                 class="card-img-top"
                                 alt="{{ $ekskul->nama_eskul }}"
                                 style="height: 200px; object-fit: cover;">
                            <div class="card-body">
                                <h5 class="fw-bold">{{ $ekskul->nama_eskul }}</h5>
                                <p class="text-muted small">{{ Str::limit($ekskul->deskripsi, 80) }}</p>
                                <p class="mb-1 text-secondary"><strong>Pembina:</strong> {{ $ekskul->pembina }}</p>
                                <p class="mb-0 text-secondary"><strong>Jadwal:</strong> {{ $ekskul->jadwal_latihan }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

</div>

<!-- Footer -->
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

<!-- CSS tambahan -->
<style>


.hover-scale { transition: transform 0.3s ease, box-shadow 0.3s ease; }
.hover-scale:hover { transform: translateY(-5px) scale(1.03); box-shadow: 0 10px 18px rgba(0,0,0,0.15); }

.carousel-caption { top: 50%; transform: translateY(-50%); text-shadow: 0 3px 6px rgba(0,0,0,0.6); }
footer a:hover { text-decoration: underline; }

.gallery-img { transition: transform 0.4s ease, box-shadow 0.3s ease; border-radius: 6px; }
.gallery-img:hover { transform: scale(1.05); box-shadow: 0 6px 15px rgba(0,0,0,0.15); }

section h3 { font-size: 1.8rem; text-transform: uppercase; letter-spacing: 0.5px; color:#1d3596; }
.card-body h5, .card-body h6 { color: #1d3596; }

.carousel-control-prev-icon,
.carousel-control-next-icon {
    background-color: #1d3596;
    border-radius: 50%;
    padding: 10px;
}

@media (max-width: 768px) {
    section h3 { font-size: 1.4rem; }
}
</style>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@endsection
