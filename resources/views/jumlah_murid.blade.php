@extends('menuUtama')

@section('content')
<div class="container mt-5">

    <h2 class="mb-5 text-center fw-bold" style="color:#1d3596;">Statistik Siswa SMK YPC Tasikmalaya</h2>

    <div class="row g-4 justify-content-center">

        <!-- Total Siswa -->
        <div class="col-md-3">
            <a href="{{ route('total-murid') }}" class="text-decoration-none">
                <div class="glass-box text-center p-4">
                    <i class="fas fa-chalkboard-teacher fa-2x mb-2 text-primary"></i>
                    <h5 class="text-secondary mb-1">Total Murid</h5>
                    <h2 class="text-primary">45</h2>
                </div>
            </a>
        </div>

        <!-- Siswa Laki-laki -->
        <div class="col-md-3">
            <div class="glass-box text-center p-4">
                <i class="fas fa-male fa-2x mb-2 text-info"></i>
                <h5 class="text-secondary mb-1">Laki-laki</h5>
                <h2 class="text-info">280</h2>
                <p class="text-muted mb-0">Jumlah siswa laki-laki</p>
            </div>
        </div>

        <!-- Siswa Perempuan -->
        <div class="col-md-3">
            <div class="glass-box text-center p-4">
                <i class="fas fa-female fa-2x mb-2" style="color:#e83e8c;"></i>
                <h5 class="text-secondary mb-1">Perempuan</h5>
                <h2 style="color:#e83e8c;">260</h2>
                <p class="text-muted mb-0">Jumlah siswa perempuan</p>
            </div>
        </div>

        <!-- Jumlah Kelas -->
        <div class="col-md-3">
            <div class="glass-box text-center p-4">
                <i class="fas fa-chalkboard fa-2x mb-2 text-success"></i>
                <h5 class="text-secondary mb-1">Jumlah Kelas</h5>
                <h2 class="text-success">12</h2>
                <p class="text-muted mb-0">Total kelas aktif</p>
            </div>
        </div>

    </div>
</div>

<style>
/* Gradient background halaman */
body {
    background: linear-gradient(to right, #d0e6f7, #f0f2f5);
}

/* Glassmorphism box */
.glass-box {
    background: rgba(255, 255, 255, 0.25);
    backdrop-filter: blur(8px);
    -webkit-backdrop-filter: blur(8px);
    border-radius: 15px;
    border: 1px solid rgba(255, 255, 255, 0.3);
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
    transition: transform 0.3s, box-shadow 0.3s;
}
.glass-box:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 30px rgba(0, 0, 0, 0.2);
}

/* Icon spacing */
.glass-box i {
    transition: transform 0.3s;
}
.glass-box:hover i {
    transform: scale(1.2);
}
</style>
@endsection
