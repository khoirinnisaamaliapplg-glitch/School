@extends('admin.menuadmin')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4">Edit Profil Sekolah</h2>

    <form action="{{ route('admin.profil.update', $profil->id_profil) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')


        <div class="mb-3">
            <label class="form-label">Nama Sekolah</label>
            <input type="text" name="nama_sekolah" value="{{ $profil->nama_sekolah }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Alamat</label>
            <textarea name="alamat" class="form-control" required>{{ $profil->alamat }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Telepon</label>
            <input type="text" name="telepon" value="{{ $profil->telepon }}" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" value="{{ $profil->email }}" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">NPSN</label>
            <input type="text" name="npsn" value="{{ $profil->npsn }}" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Tahun Berdiri</label>
            <input type="number" name="tahun_berdiri" value="{{ $profil->tahun_berdiri }}" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Nama Kepala Sekolah</label>
            <input type="text" name="nama_kepala_sekolah" value="{{ $profil->nama_kepala_sekolah }}" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Foto Sekolah</label><br>
            @if($profil->foto_sekolah)
                <img src="{{ asset('storage/'.$profil->foto_sekolah) }}" width="120" class="mb-2"><br>
            @endif
            <input type="file" name="foto_sekolah" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Logo</label><br>
            @if($profil->logo)
                <img src="{{ asset('storage/'.$profil->logo) }}" width="120" class="mb-2"><br>
            @endif
            <input type="file" name="logo" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Foto Kepala Sekolah</label><br>
            @if($profil->foto_kepala_sekolah)
                <img src="{{ asset('storage/'.$profil->foto_kepala_sekolah) }}" width="120" class="mb-2"><br>
            @endif
            <input type="file" name="foto_kepala_sekolah" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Visi</label>
            <textarea name="visi" class="form-control">{{ $profil->visi }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Misi</label>
            <textarea name="misi" class="form-control">{{ $profil->misi }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Deskripsi</label>
            <textarea name="deskripsi" class="form-control">{{ $profil->deskripsi }}</textarea>
        </div>

        <button type="submit" class="btn btn-success">Update</button>
        <a href="{{ route('admin.profil') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection
