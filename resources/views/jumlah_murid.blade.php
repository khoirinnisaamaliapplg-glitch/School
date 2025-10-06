@extends('menuUtama')

@section('content')
<div class="container-fluid p-0">

    <!-- Judul Halaman -->
    <div class="text-center my-5">
        <h2 class="fw-bold" style="color:#1d3596;">Statistik Siswa SMK YPC Tasikmalaya</h2>
        <p class="text-muted">Lihat ringkasan jumlah siswa dan informasi penting lainnya</p>
    </div>

    <div class="row g-4 justify-content-center">

        <!-- Total Siswa -->
        <div class="col-sm-6 col-md-4 col-lg-3">
            <a href="{{ route('total-murid') }}" class="text-decoration-none">
                <div class="glass-box text-center p-4 h-100 d-flex flex-column justify-content-center align-items-center">
                    <div class="icon-circle mb-3">
                        <i class="fas fa-chalkboard-teacher fa-2x text-primary"></i>
                    </div>
                    <h5 class="text-secondary mb-1">Total Siswa</h5>
                    <h2 class="text-primary fw-bold">45</h2>
                </div>
            </a>
        </div>

    </div>
</div>

<style>
/* Gradient background halaman */
body {
    background: linear-gradient(to right, #d0e6f7, #f0f2f5);
    min-height: 100vh;
}

/* Glassmorphism box */
.glass-box {
    background: rgba(255, 255, 255, 0.3);
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
    border-radius: 20px;
    border: 1px solid rgba(255, 255, 255, 0.4);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
    transition: transform 0.3s, box-shadow 0.3s;
}
.glass-box:hover {
    transform: translateY(-8px);
    box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
}

/* Icon styling */
.icon-circle {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.5);
    display: flex;
    justify-content: center;
    align-items: center;
    transition: transform 0.3s, background 0.3s;
}
.glass-box:hover .icon-circle {
    transform: scale(1.2);
    background: rgba(255, 255, 255, 0.7);
}

/* Teks */
h5 {
    font-weight: 500;
}
h2 {
    font-weight: 700;
    font-size: 2.5rem;
}
</style>
@endsection
