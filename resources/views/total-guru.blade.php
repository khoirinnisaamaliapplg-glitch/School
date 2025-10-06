@extends('menuUtama')

@section('content')
<div class="container-fluid p-0">

    <!-- Banner -->
    <div class="banner position-relative mb-4">
        <img src="{{ asset('assets/image/hariguru.jpg') }}" class="w-100" style="max-height: 400px; object-fit: cover;" alt="Banner Guru">
        <div class="position-absolute top-50 start-50 translate-middle text-center text-white banner-overlay px-3">
            <h1 class="fw-bold fs-2 fs-md-1">Total Guru SMK YPC Tasikmalaya</h1>
            <p class="fs-6 fs-md-5">Daftar lengkap guru aktif di sekolah</p>
        </div>
    </div>

    <!-- Statistik Jumlah Guru -->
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

    <!-- Tabel Guru -->
    <div class="card border-0 shadow-sm p-3 mb-4">
        <h4 class="fw-semibold mb-3" style="color:#1d3596;">Daftar Guru</h4>
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle" id="guruTable">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Foto</th>
                        <th>Nama Guru</th>
                        <th>NIP</th>
                        <th>Mata Pelajaran</th>
                        <th>Tahun Masuk</th>
                        <th>Email</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($gurus as $index => $guru)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>
                            <img src="{{ asset('storage/' . $guru->foto) }}" alt="{{ $guru->nama_guru }}" width="50" class="rounded-circle img-fluid">
                        </td>
                        <td>{{ $guru->nama_guru }}</td>
                        <td>{{ $guru->nip ?? '-' }}</td>
                        <td>{{ $guru->mapel ?? '-' }}</td>
                        <td>{{ $guru->tahun_masuk ?? '-' }}</td>
                        <td class="text-break">{{ $guru->email ?? '-' }}</td>
                    </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center">Belum ada data guru.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

<!-- Banner overlay & hover -->
<style>
.banner-overlay {
    text-shadow: 0 3px 6px rgba(0,0,0,0.6);
}
.hover-scale {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.hover-scale:hover {
    transform: translateY(-5px) scale(1.03);
    box-shadow: 0 10px 20px rgba(0,0,0,0.15);
}

/* Responsive tweak */
@media (max-width: 768px) {
    .banner-overlay h1 {
        font-size: 1.4rem;
    }
    .banner-overlay p {
        font-size: 0.9rem;
    }
    .card .display-5 {
        font-size: 2rem;
    }
    table th, table td {
        font-size: 0.85rem;
        white-space: nowrap;
    }
}
</style>

<!-- DataTables -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script>
$(document).ready(function () {
    $('#guruTable').DataTable({
        responsive: true,   
        autoWidth: false,
        language: {
            url: "//cdn.datatables.net/plug-ins/1.13.6/i18n/id.json"
        }
    });
});
</script>
@endsection
