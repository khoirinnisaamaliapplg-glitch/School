@extends('menuUtama')

@section('content')
<div class="container mt-5">

    {{-- Banner Sekolah --}}
    <div class="row mb-4">
        <div class="col-12 position-relative banner-sekolah" 
             style="height: 300px; background: url('{{ $profil->foto_sekolah ? asset('storage/'.$profil->foto_sekolah) : asset('assets/image/sekolah.jpg') }}') center/cover no-repeat; border-radius: 15px;">
            <div style="background-color: rgba(0,0,0,0.4); position:absolute; top:0; left:0; width:100%; height:100%; border-radius:15px;"></div>

            {{-- Logo Sekolah --}}
            <div class="position-absolute" style="top:20px; left:20px;">
                <img src="{{ $profil->logo ? asset('storage/'.$profil->logo) : asset('assets/image/logo4.png') }}" 
                     style="width:120px; height:120px; object-fit:contain; border-radius:10px;" 
                     alt="Logo Sekolah">
            </div>

            {{-- Nama Sekolah --}}
            <div class="position-absolute w-100 h-100 d-flex align-items-center justify-content-center text-white">
                <h2 class="mb-0 fw-bold">{{ $profil->nama_sekolah ?? 'Nama Sekolah Belum Diisi' }}</h2>
            </div>
        </div>
    </div>

    <div class="row">

        {{-- Kolom Kiri: Kepala Sekolah --}}
        <div class="col-md-4 mb-4 text-center">
            <h6 class="fw-bold">Kepala Sekolah</h6>
            <img src="{{ $profil->foto_kepala_sekolah ? asset('storage/'.$profil->foto_kepala_sekolah) : asset('assets/image/kepala.jpg') }}" 
                 class="rounded-circle border border-primary mb-3" 
                 style="width:180px; height:180px; object-fit:cover;">
            <h5>{{ $profil->nama_kepala_sekolah ?? 'Belum Diisi' }}</h5>
            <small class="text-muted">Kepala Sekolah</small>
        </div>

        {{-- Kolom Kanan: Informasi, Visi & Misi, Deskripsi --}}
        <div class="col-md-8">

            {{-- Informasi Sekolah --}}
            <div class="card mb-3 shadow-sm">
                <div class="card-body">
                    <h4 class="card-title text-primary">Informasi Sekolah</h4>
                    <p><strong>NPSN:</strong> {{ $profil->npsn ?? '-' }}</p>
                    <p><strong>Tahun Berdiri:</strong> {{ $profil->tahun_berdiri ?? '-' }}</p>
                    <p><strong>Alamat:</strong> {{ $profil->alamat ?? '-' }}</p>
                    <p><strong>Telepon:</strong> {{ $profil->telepon ?? '-' }}</p>
                    <p><strong>Email:</strong> {{ $profil->email ?? '-' }}</p>
                </div>
            </div>

            {{-- Visi & Misi --}}
            <div class="row mb-3">
                <div class="col-md-6 mb-2">
                    <div class="card shadow-sm text-white bg-primary h-100">
                        <div class="card-body">
                            <h5 class="card-title">Visi</h5>
                            <p class="card-text">{{ $profil->visi ?? '-' }}</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 mb-2">
                    <div class="card shadow-sm text-white bg-success h-100">
                        <div class="card-body">
                            <h5 class="card-title">Misi</h5>
                            <p class="card-text">{{ $profil->misi ?? '-' }}</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Deskripsi --}}
            <div class="card mb-3 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title text-warning">Deskripsi</h5>
                    <p>{{ $profil->deskripsi ?? '-' }}</p>
                </div>
            </div>

        </div>

    </div>
</div>

<style>
.banner-sekolah {
    border-radius: 15px;
}
.card {
    border-radius: 10px;
}
</style>
@endsection
