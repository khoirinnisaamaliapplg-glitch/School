@extends('admin.menuAdmin')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4">Edit Ekstrakurikuler</h2>

    <form action="{{ route('admin.eskul.update', $ekskul->id_eskul) }}" method="POST" enctype="multipart/form-data">
        @csrf @method('PUT')
        <div class="mb-3">
            <label>Nama Eskul</label>
            <input type="text" name="nama_eskul" class="form-control" value="{{ $ekskul->nama_eskul }}" required>
        </div>
        <div class="mb-3">
            <label>Pembina</label>
            <input type="text" name="pembina" class="form-control" value="{{ $ekskul->pembina }}" required>
        </div>
        <div class="mb-3">
            <label>Jadwal Latihan</label>
            <input type="text" name="jadwal_latihan" class="form-control" value="{{ $ekskul->jadwal_latihan }}" required>
        </div>
        <div class="mb-3">
            <label>Deskripsi</label>
            <textarea name="deskripsi" class="form-control" rows="4" required>{{ $ekskul->deskripsi }}</textarea>
        </div>
        <div class="mb-3">
            <label>Gambar</label><br>
            @if($ekskul->gambar)
                <img src="{{ asset('storage/'.$ekskul->gambar) }}" width="120" class="mb-2"><br>
            @endif
            <input type="file" name="gambar" class="form-control">
        </div>
        <button type="submit" class="btn btn-success">Update</button>
    </form>
</div>
@endsection
