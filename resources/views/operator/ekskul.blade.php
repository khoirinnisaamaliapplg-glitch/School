@extends('operator.menuOperator')

@section('content')
<div class="container mt-4">

    <!-- Banner -->
    <div class="banner position-relative mb-4">
        <img src="{{ asset('assets/image/banner.jpg') }}" class="w-100" style="max-height: 400px; object-fit: cover;" alt="Banner Ekstrakurikuler">
        <div class="position-absolute top-50 start-50 translate-middle text-center text-white banner-overlay">
            <h1 class="fw-bold">Daftar Ekstrakurikuler SMK YPC Tasikmalaya</h1>
            <p class="fs-5">Kegiatan ekstrakurikuler aktif di sekolah</p>
        </div>
    </div>

    <!-- Statistik Jumlah Ekstrakurikuler -->
    <div class="row mb-4">
        <div class="col-12 col-md-4 mx-auto">
            <div class="card border-0 shadow-sm text-white text-center" style="background-color: #1d3596;">
                <div class="card-body py-4">
                    <h5 class="card-title fs-5 fw-semibold">Jumlah Ekstrakurikuler</h5>
                    <h2 class="display-4 fw-bold">{{ $ekskuls->count() }}</h2>
                    <p class="card-text">Ekstrakurikuler aktif di sekolah</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Daftar Ekstrakurikuler -->
    <div class="card shadow-sm">
        <div class="card-body">
            <!-- <a href="{{ route('operator.ekskul.create') }}" class="btn btn-primary mb-3">
                <i class="bi bi-plus-circle"></i> Tambah Ekstrakurikuler
            </a> -->

            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Gambar</th>
                        <th>Nama Ekstrakurikuler</th>
                        <th>Pembina</th>
                        <th>Jadwal Latihan</th>
                        <th>Deskripsi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($ekskuls as $index => $ekskul)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>
                                @if($ekskul->gambar)
                                    <img src="{{ asset('storage/' . $ekskul->gambar) }}" alt="{{ $ekskul->nama_eskul }}" width="60" class="rounded">
                                @endif
                            </td>
                            <td>{{ $ekskul->nama_eskul }}</td>
                            <td>{{ $ekskul->pembina }}</td>
                            <td>{{ $ekskul->jadwal_latihan }}</td>
                            <td>{{ $ekskul->deskripsi }}</td>
                            <td>
                                <a href="{{ route('operator.ekskul.edit', $ekskul->id_eskul) }}" class="btn btn-warning btn-sm">
                                    <i class="bi bi-pencil"></i> Edit
                                </a>
                                <form action="{{ route('operator.ekskul.destroy', $ekskul->id_eskul) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus ekstrakurikuler ini?')">
                                        <i class="bi bi-trash"></i> Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                    @if($ekskuls->count() == 0)
                        <tr>
                            <td colspan="7" class="text-center">Belum ada data ekstrakurikuler</td>
                        </tr>
                    @endif
                </tbody>
            </table>

        </div>
    </div>
</div>
@endsection
