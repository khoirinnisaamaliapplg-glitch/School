@extends('menuUtama')

@section('content')
<div class="container mt-5">



    {{--  Statistik Jumlah Murid --}}
    <div class="row mb-4">
        <div class="col-12 col-md-4 mx-auto">
            <div class="card border-0 shadow-sm text-white text-center" style="background-color: #1d3596;">
                <div class="card-body py-4">
                    <h5 class="card-title fs-5 fw-semibold">Jumlah Murid</h5>
                    <h2 class="display-4 fw-bold">{{ $siswas->count() }}</h2>
                    <p class="card-text">Murid aktif di sekolah</p>
                </div>
            </div>
        </div>
    </div>

    {{--  Tabel Murid  --}}
    <div class="card shadow-sm">
        <div class="card-body">
            <table id="muridTable" class="table table-striped table-bordered" style="width:100%">
                <thead class="table-primary">
                    <tr>
                        <th>No</th>
                        <th>NISN</th>
                        <th>Nama Siswa</th>
                        <th>Jenis Kelamin</th>
                        <th>Tahun Masuk</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($siswas as $index => $siswa)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $siswa->nisn ?? '-' }}</td>
                        <td>{{ $siswa->nama_siswa ?? '-' }}</td>
                        <td>{{ $siswa->jenis_kelamin ?? '-' }}</td>
                        <td>{{ $siswa->tahun_masuk ?? '-' }}</td>

                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center">Belum ada data murid.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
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

{{--  DataTables CSS & JS --}}
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<script>
$(document).ready(function() {
    $('#muridTable').DataTable({
        paging: true,
        searching: true,
        ordering: true,
        info: true
    });
});
</script>

<style>
.banner-overlay {
    text-shadow: 0 3px 6px rgba(0,0,0,0.6);
}
</style>

@endsection
