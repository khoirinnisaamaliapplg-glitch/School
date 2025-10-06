@extends('admin.menuadmin')

@section('content')
<div class="container mt-5">

    <!-- Banner -->
    {{-- <div class="banner position-relative mb-4">
        <img src="{{ asset('assets/image/hariguru.jpg') }}" class="w-100" style="max-height: 400px; object-fit: cover;" alt="Banner Guru">
        <div class="position-absolute top-50 start-50 translate-middle text-center text-white banner-overlay">
            <h1 class="fw-bold">Total Murid SMK YPC Tasikmalaya</h1>
            <p class="fs-5">Daftar lengkap Murid aktif di sekolah</p>
        </div>
    </div> --}}

    <!-- Statistik Jumlah Murid -->
    {{-- <div class="row mb-4">
        <div class="col-12 col-md-4 mx-auto">
            <div class="card border-0 shadow-sm text-white text-center" style="background-color: #1d3596;">
                <div class="card-body py-4">
                    <h5 class="card-title fs-5 fw-semibold">Jumlah Murid</h5>
                    <h2 class="display-4 fw-bold">{{ $siswas->count() }}</h2>
                    <p class="card-text">Murid aktif di sekolah</p>
                </div>
            </div>
        </div>
    </div> --}}

    <h2 class="mb-4 text-primary">Data Murid</h2>

    <!-- Tabel Murid -->
    <div class="card shadow-sm">
        <div class="card-body">
            <!-- Tombol Tambah -->
            <a href="{{ route('admin.murid.create') }}" class="btn btn-primary mb-3">
                <i class="bi bi-plus-circle"></i> Tambah Murid
            </a>
            <table id="muridTable" class="table table-striped table-bordered" style="width:100%">
                <thead class="table-primary">
                    <tr>
                        <th>No</th>
                        <th>NISN</th>
                        <th>Nama Siswa</th>
                        <th>Jenis Kelamin</th>
                        <th>Tahun Masuk</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($siswas as $index => $siswa)
                    <tr>
                        <td>{{ $index+1 }}</td>
                        <td>{{ $siswa->nisn }}</td>
                        <td>{{ $siswa->nama_siswa }}</td>
                        <td>{{ $siswa->jenis_kelamin }}</td>
                        <td>{{ $siswa->tahun_masuk }}</td>
                        <td class="text-center">
                            <!-- Tombol Edit -->
                           <a href="{{ route('admin.murid.edit', $siswa->id_siswa) }}" class="btn btn-warning btn-sm">
                                <i class="bi bi-pencil"></i> Edit
                            </a>

                            <!-- Tombol Hapus -->
                           <form action="{{ route('admin.murid.destroy', $siswa->id_siswa) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus data ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm">
                                    <i class="bi bi-trash"></i> Hapus
                                </button>
                            </form>

                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- DataTables CSS & JS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<script>
$(document).ready(function() {
    $('#muridTable').DataTable();
});
</script>
@endsection
