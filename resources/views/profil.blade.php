@extends('menuUtama')

@section('content')
<div class="container-fluid p-0">

    {{-- Banner Sekolah --}}
    <div class="row mb-4">
        <div class="col-12 position-relative banner-sekolah animate-fade-up">
            <img src="{{ $profil->foto_sekolah ? asset('storage/'.$profil->foto_sekolah) : asset('assets/image/sekolah.jpg') }}" 
                 class="w-100 h-100 rounded-15 object-cover" alt="Foto Sekolah">

            {{-- Overlay --}}
            <div class="overlay d-flex align-items-center justify-content-center">
                <h2 class="text-white fw-bold text-center px-3 animate-fade-up" style="animation-delay: 0.3s;">
                    {{ $profil->nama_sekolah ?? 'Nama Sekolah Belum Diisi' }}
                </h2>
            </div>

            {{-- Logo Sekolah --}}
            <div class="position-absolute logo-sekolah animate-fade-up" style="animation-delay:0.6s;">
                <img src="{{ $profil->logo ? asset('storage/'.$profil->logo) : asset('assets/image/logo4.png') }}" 
                     class="rounded-10 object-contain" alt="Logo Sekolah">
            </div>
        </div>
    </div>

    <div class="row g-4">
        {{-- Kolom Kiri: Kepala Sekolah --}}
        <div class="col-md-4 text-center animate-fade-up" style="animation-delay:0.9s;">
            <h6 class="fw-bold mb-3">Kepala Sekolah</h6>
            <img src="{{ $profil->foto_kepala_sekolah ? asset('storage/'.$profil->foto_kepala_sekolah) : asset('assets/image/kepala.jpg') }}" 
                 class="rounded-circle border border-primary foto-kepala mb-3" alt="Kepala Sekolah">
            <h5>{{ $profil->nama_kepala_sekolah ?? 'Belum Diisi' }}</h5>
            <small class="text-muted">Kepala Sekolah</small>
        </div>

        {{-- Kolom Kanan: Informasi, Visi & Misi, Deskripsi --}}
        <div class="col-md-8">
            {{-- Informasi Sekolah --}}
            <div class="card shadow-sm mb-3 animate-fade-up" style="animation-delay:1.2s;">
                <div class="card-body">
                    <h4 class="text-primary mb-3">Informasi Sekolah</h4>
                    <p><strong>NPSN:</strong> {{ $profil->npsn ?? '-' }}</p>
                    <p><strong>Tahun Berdiri:</strong> {{ $profil->tahun_berdiri ?? '-' }}</p>
                    <p><strong>Alamat:</strong> {{ $profil->alamat ?? '-' }}</p>
                    <p><strong>Telepon:</strong> {{ $profil->telepon ?? '-' }}</p>
                    <p><strong>Email:</strong> {{ $profil->email ?? '-' }}</p>
                </div>
            </div>

            {{-- Visi & Misi --}}
            <div class="row g-3 mb-3">
                <div class="col-md-6 animate-fade-up" style="animation-delay:1.5s;">
                    <div class="card shadow-sm text-white bg-primary h-100">
                        <div class="card-body">
                            <h5 class="card-title">Visi</h5>
                            <p class="card-text">{{ $profil->visi ?? '-' }}</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 animate-fade-up" style="animation-delay:1.8s;">
                    <div class="card shadow-sm text-white bg-success h-100">
                        <div class="card-body">
                            <h5 class="card-title">Misi</h5>
                            <p class="card-text">{{ $profil->misi ?? '-' }}</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Deskripsi --}}
            <div class="card shadow-sm mb-3 animate-fade-up" style="animation-delay:2.1s;">
                <div class="card-body">
                    <h5 class="text-warning mb-3">Deskripsi</h5>
                    <p>{{ $profil->deskripsi ?? '-' }}</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Footer --}}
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
</div>

<style>
/* Banner Sekolah */
.banner-sekolah {
    border-radius: 15px;
    overflow: hidden;
    position: relative;
}
.banner-sekolah img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}
.overlay {
    background-color: rgba(0,0,0,0.4);
    position: absolute;
    top:0; left:0;
    width: 100%;
    height: 100%;
    display: flex;
    justify-content: center;
    align-items: center;
}
.logo-sekolah {
    position: absolute;
    top: 20px;
    left: 20px;
    width: 120px;
    height: 120px;
}
.logo-sekolah img {
    width: 100%;
    height: 100%;
    object-fit: contain;
    border-radius: 10px;
}

/* Foto Kepala Sekolah */
.foto-kepala {
    width: 180px;
    height: 180px;
    object-fit: cover;
}

/* Card */
.card {
    border-radius: 10px;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.15);
}

/* Animasi Fade Up */
.animate-fade-up {
    opacity: 0;
    transform: translateY(30px);
    animation: fadeUp 0.8s ease forwards;
}
@keyframes fadeUp {
    0% { opacity: 0; transform: translateY(30px); }
    100% { opacity: 1; transform: translateY(0); }
}
</style>
@endsection
