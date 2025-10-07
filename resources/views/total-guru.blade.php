@extends('menuUtama')

@section('content')
<div class="container-fluid p-0">

    {{-- Statistik Jumlah Guru --}}
    <div class="row mb-4 justify-content-center">
        <div class="col-12 col-md-6 col-lg-4">
            <div class="card border-0 shadow-sm text-white text-center hover-scale" style="background-color: #1d3596;">
                <div class="card-body py-4">
                    <h5 class="card-title fs-6 fw-semibold">Jumlah Guru</h5>
                    <h2 class="display-5 fw-bold">{{ $gurus->count() }}</h2>
                    <p class="card-text">Guru aktif di sekolah</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Card Daftar Guru --}}
    <div class="card border-0 shadow-sm p-4 mb-4 bg-light bg-opacity-75">
        <h4 class="fw-semibold mb-4 text-primary text-center">Daftar Guru</h4>

        <div class="row g-4">
            @forelse ($gurus as $guru)
                <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                    <div class="card border-0 shadow-sm hover-scale h-100 overflow-hidden">
                        <!-- Foto Guru Full -->
                        <div class="foto-wrapper">
                            <img src="{{ asset('storage/' . $guru->foto) }}"
                                 alt="{{ $guru->nama_guru }}"
                                 class="foto-guru">
                        </div>

                        <!-- Informasi Guru -->
                        <div class="card-body text-center p-3 bg-white">
                            <h6 class="fw-bold text-dark mb-1">{{ $guru->nama_guru }}</h6>
                            <small class="text-muted d-block mb-1">{{ $guru->nip ?? '-' }}</small>
                            <span class="badge bg-primary-subtle text-primary fw-semibold px-3 py-2 rounded-pill">
                                {{ $guru->mapel ?? '-' }}
                            </span>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center text-muted py-4">
                    Belum ada data guru.
                </div>
            @endforelse
        </div>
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

</div>

<!-- Styling -->
<style>
/* ======== Foto Guru Full ======== */
.foto-wrapper {
    width: 100%;
    height: 100%;
    aspect-ratio: 3/4; /* proporsi foto lebih tinggi */
    overflow: hidden;
    border-radius: 0;
}

.foto-guru {
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center;
    transition: transform 0.5s ease;
    display: block;
}

/* Efek zoom saat hover */
.card:hover .foto-guru {
    transform: scale(1.08);
}

/* Card tampilan umum */
.hover-scale {
    transition: all 0.3s ease;
    border-radius: 10px;
}
.hover-scale:hover {
    transform: translateY(-6px);
    box-shadow: 0 12px 25px rgba(0,0,0,0.15);
}

/* Badge mapel */
.bg-primary-subtle {
    background-color: rgba(29, 53, 150, 0.1);
    border: 1px solid rgba(29, 53, 150, 0.3);
}

/* Responsif */
@media (max-width: 768px) {
    .foto-wrapper {
        aspect-ratio: 3/4;
    }
}
</style>
@endsection
