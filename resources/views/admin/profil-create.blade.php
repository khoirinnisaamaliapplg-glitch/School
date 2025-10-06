@extends('admin.menuadmin')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4">Tambah Profil Sekolah</h2>

    <form action="{{ route('admin.profil.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label class="form-label">Nama Sekolah</label>
            <input type="text" name="nama_sekolah" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Alamat</label>
            <textarea name="alamat" class="form-control" required></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Telepon</label>
            <input type="text" name="telepon" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">NPSN</label>
            <input type="text" name="npsn" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Tahun Berdiri</label>
            <input type="number" name="tahun_berdiri" class="form-control" maxlength="4">
        </div>

        <div class="mb-3">
            <label class="form-label">Nama Kepala Sekolah</label>
            <input type="text" name="nama_kepala_sekolah" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Foto Sekolah</label>
            <input type="file" name="foto_sekolah" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Logo</label>
            <input type="file" name="logo" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Foto Kepala Sekolah</label>
            <input type="file" name="foto_kepala_sekolah" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Visi</label>
            <textarea name="visi" class="form-control"></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Misi</label>
            <textarea name="misi" class="form-control"></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Deskripsi</label>
            <textarea name="deskripsi" class="form-control"></textarea>
        </div>

        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('admin.profil') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection
