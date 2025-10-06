@extends('admin.menuadmin')

@section('content')
<div class="container mt-4">

    @if(!$profil)
        <div class="alert alert-warning text-center">
            Belum ada data profil sekolah.
            <a href="{{ route('admin.profil-create') }}" class="btn btn-sm btn-primary ms-2">+ Tambah Profil</a>
        </div>
    @else
        <div class="card shadow">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">Profil Sekolah</h4>
            </div>
            <div class="card-body">

                <!-- Banner / Foto Sekolah -->
                <div class="mb-4 text-center">
                    @if($profil->foto_sekolah)
                        <img src="{{ asset('storage/'.$profil->foto_sekolah) }}" 
                             alt="Foto Sekolah" class="img-fluid rounded shadow" style="max-height:250px;">
                    @else
                        <p class="text-muted">Foto sekolah belum ada</p>
                    @endif
                </div>

                <!-- Logo + Foto Kepala Sekolah -->
                <div class="row mb-4">
                    <div class="col-md-6 text-center">
                        <h6 class="fw-bold">Logo Sekolah</h6>
                        @if($profil->logo)
                            <img src="{{ asset('storage/'.$profil->logo) }}" 
                                 alt="Logo Sekolah" width="120" height="120" class="img-thumbnail">
                        @else
                            <p class="text-muted">Logo belum ada</p>
                        @endif
                    </div>
                    <div class="col-md-6 text-center">
                        <h6 class="fw-bold">Foto Kepala Sekolah</h6>
                       @if($profil->foto_kepala_sekolah)
                            <img src="{{ asset('storage/'.$profil->foto_kepala_sekolah) }}" 
                                alt="Foto Kepala Sekolah" 
                                class="img-thumbnail" width="200">
                        @else
                            <p class="text-muted">Foto kepala sekolah belum ada.</p>
                        @endif

                    </div>
                </div>

                <!-- Detail Profil -->
                <table class="table table-bordered">
                    <tr><th>NPSN</th><td>{{ $profil->npsn ?? '-' }}</td></tr>
                    <tr><th>Tahun Berdiri</th><td>{{ $profil->tahun_berdiri ?? '-' }}</td></tr>
                    <tr><th>Nama Sekolah</th><td>{{ $profil->nama_sekolah ?? '-' }}</td></tr>
                    <tr><th>Alamat</th><td>{{ $profil->alamat ?? '-' }}</td></tr>
                    <tr><th>Telepon</th><td>{{ $profil->telepon ?? '-' }}</td></tr>
                    <tr><th>Email</th><td>{{ $profil->email ?? '-' }}</td></tr>
                    <tr><th>Visi</th><td>{{ $profil->visi ?? '-' }}</td></tr>
                    <tr><th>Misi</th><td>{{ $profil->misi ?? '-' }}</td></tr>
                    <tr><th>Deskripsi</th><td>{{ $profil->deskripsi ?? '-' }}</td></tr>
                </table>

                <!-- Tombol CRUD -->
                <div class="mt-3 d-flex gap-2">
                    <a href="{{ route('admin.profil-edit', $profil->id_profil) }}" class="btn btn-warning">Edit</a>
                    <form action="{{ route('admin.profil-sekolah.destroy', $profil->id_profil) }}" method="POST" onsubmit="return confirm('Yakin hapus profil ini?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger">Hapus</button>
                    </form>
                </div>
            </div>
        </div>
    @endif

</div>
@endsection
