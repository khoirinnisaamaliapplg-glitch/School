@extends('admin.menuadmin')

@section('content')
<div class="container mt-5">
    <h2 class="mb-4 text-primary text-center">Edit Data Guru</h2>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('admin.guru.update', $guru->id_guru) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Nama Guru</label>
                    <input type="text" name="nama_guru" class="form-control" value="{{ $guru->nama_guru }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">NIP</label>
                    <input type="text" name="nip" class="form-control" value="{{ $guru->nip }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Mapel</label>
                    <input type="text" name="mapel" class="form-control" value="{{ $guru->mapel }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Foto</label><br>
                    <img src="{{ asset('storage/'.$guru->foto) }}" alt="Foto Guru" width="80" class="mb-2 rounded">
                    <input type="file" name="foto" class="form-control" accept="image/*">
                </div>

                <div class="d-flex justify-content-end">
                    <a href="{{ route('admin.guru') }}" class="btn btn-secondary me-2">Batal</a>
                    <button type="submit" class="btn btn-primary">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
