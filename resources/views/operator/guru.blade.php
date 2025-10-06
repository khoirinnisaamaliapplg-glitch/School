@extends('operator.menuOperator')

@section('content')
<div class="container mt-4">

    <!-- Banner -->
    <div class="banner position-relative mb-4">
        <img src="{{ asset('assets/image/hariguru.jpg') }}" class="w-100" style="max-height: 400px; object-fit: cover;" alt="Banner Guru">
        <div class="position-absolute top-50 start-50 translate-middle text-center text-white banner-overlay">
            <h1 class="fw-bold">Total Guru SMK YPC Tasikmalaya</h1>
            <p class="fs-5">Daftar lengkap Guru aktif di sekolah</p>
        </div>
    </div>

    <!-- Statistik Jumlah Guru -->
    <div class="row mb-4">
        <div class="col-12 col-md-4 mx-auto">
            <div class="card border-0 shadow-sm text-white text-center" style="background-color: #1d3596;">
                <div class="card-body py-4">
                    <h5 class="card-title fs-5 fw-semibold">Jumlah Guru</h5>
                    <h2 class="display-4 fw-bold">{{ $gurus->count() }}</h2>
                    <p class="card-text">Guru aktif di sekolah</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Daftar Guru -->
    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Foto</th>
                        <th>Nama Guru</th>
                        <th>NIP</th>
                        <th>Mata Pelajaran</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($gurus as $index => $guru)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>
                                @if($guru->foto)
                                    <img src="{{ asset('storage/' . $guru->foto) }}" alt="{{ $guru->nama_guru }}" width="60" class="rounded">
                                @endif
                            </td>
                            <td>{{ $guru->nama_guru }}</td>
                            <td>{{ $guru->nip }}</td>
                            <td>{{ $guru->mapel }}</td>
                        </tr>
                    @endforeach
                    @if($gurus->count() == 0)
                        <tr>
                            <td colspan="5" class="text-center">Belum ada data guru</td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
