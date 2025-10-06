@extends('admin.menuadmin')

@section('content')
<div class="container mt-5">
    <h2 class="mb-4 text-primary text-center">Tambah Guru Baru</h2>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('admin.guru.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Nama Guru</label>
                    <input type="text" name="nama_guru" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">NIP</label>
                    <input type="text" name="nip" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Mapel</label>
                    <input type="text" name="mapel" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Foto</label>
                    <input type="file" name="foto" class="form-control" accept="image/*" required>
                </div>

                <div class="d-flex justify-content-end">
                    <a href="{{ route('admin.guru') }}" class="btn btn-secondary me-2">Batal</a>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
