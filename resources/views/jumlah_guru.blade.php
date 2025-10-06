@extends('menuUtama')

@section('content')
<div class="container mt-5">

    <h2 class="mb-5 text-center fw-bold" style="color:#1d3596;">Statistik Guru SMK YPC Tasikmalaya</h2>

    <div class="row g-4 justify-content-center">

        <!-- Total Guru -->
       <div class="col-md-3">
    <a href="{{ route('total-guru') }}" class="text-decoration-none">
        <div class="glass-box text-center p-4">
            <i class="fas fa-chalkboard-teacher fa-2x mb-2 text-primary"></i>
            <h5 class="text-secondary mb-1">Total Guru</h5>
            <h2 class="text-primary">45</h2>
        </div>
    </a>
</div>


        <!-- Guru Tetap -->
        <div class="col-md-3">
            <div class="glass-box text-center p-4">
                <i class="fas fa-user-check fa-2x mb-2 text-success"></i>
                <h5 class="text-secondary mb-1">Guru Tetap</h5>
                <h2 class="text-success">30</h2>
            </div>
        </div>

        <!-- Guru Honorer -->
        <div class="col-md-3">
            <div class="glass-box text-center p-4">
                <i class="fas fa-user-clock fa-2x mb-2 text-warning"></i>
                <h5 class="text-secondary mb-1">Guru Honorer</h5>
                <h2 class="text-warning">15</h2>
            </div>
        </div>

        <!-- Guru TIK -->
        <div class="col-md-3">
            <div class="glass-box text-center p-4">
                <i class="fas fa-laptop-code fa-2x mb-2 text-info"></i>
                <h5 class="text-secondary mb-1">Guru TIK</h5>
                <h2 class="text-info">5</h2>
            </div>
        </div>

    </div>
</div>

<style>
body {
    background: linear-gradient(to right, #d0e6f7, #f0f2f5);
}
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
.glass-box i {
    transition: transform 0.3s;
}
.glass-box:hover i {
    transform: scale(1.2);
}
</style>
@endsection
