@extends('operator.menuOperator')

@section('content')
<div class="container-fluid">
    <h2 class="mb-4 text-primary fw-bold">Dashboard Operator</h2>

    <div class="row g-4">
        <!-- Card Jumlah Murid -->
        <div class="col-md-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body text-center">
                    <i class="bi bi-people-fill fs-1 text-primary"></i>
                    <h5 class="mt-3">Jumlah Murid</h5>
                    <p class="display-6 fw-bold text-dark">{{ $siswas }}</p>
                    <a href="{{ route('operator.murid') }}" class="btn btn-sm btn-outline-primary">Lihat Detail</a>
                </div>
            </div>
        </div>

        <!-- Card Jumlah Guru -->
        <div class="col-md-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body text-center">
                    <i class="bi bi-person-badge-fill fs-1 text-success"></i>
                    <h5 class="mt-3">Jumlah Guru</h5>
                    <p class="display-6 fw-bold text-dark">{{ $gurus }}</p>
                    <a href="{{ route('operator.guru') }}" class="btn btn-sm btn-outline-success">Lihat Detail</a>
                </div>
            </div>
        </div>

        <!-- Card Ekstrakurikuler -->
        <div class="col-md-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body text-center">
                    <i class="bi bi-bookmark-star-fill fs-1 text-warning"></i>
                    <h5 class="mt-3">Ekstrakurikuler</h5>
                    <p class="display-6 fw-bold text-dark">{{ $jumlahEkskul }}</p>
                    <a href="{{ route('operator.ekskul') }}" class="btn btn-sm btn-outline-warning">Lihat Detail</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
