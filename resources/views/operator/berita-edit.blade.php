@extends('operator.menuOperator')

@section('content')
<div class="container mt-4">
    <h2>Edit Berita</h2>

    <form action="{{ route('operator.berita.update', $berita->id_berita) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Judul</label>
            <input type="text" name="judul" class="form-control" value="{{ old('judul', $berita->judul) }}" required>
        </div>

        <div class="mb-3">
            <label>Isi</label>
            <textarea name="isi" class="form-control" rows="5" required>{{ old('isi', $berita->isi) }}</textarea>
        </div>

        <div class="mb-3">
            <label>Tanggal</label>
            <input type="date" name="tanggal" class="form-control" value="{{ old('tanggal', $berita->tanggal) }}" required>
        </div>

        <div class="mb-3">
            <label>Gambar</label>
            <input type="file" name="gambar" class="form-control">
            @if($berita->gambar)
                <div class="mt-2">
                    <img src="{{ asset('storage/'.$berita->gambar) }}" width="150" alt="Gambar Berita">
                </div>
            @endif
        </div>

        <button class="btn btn-success">Update</button>
    </form>
</div>
@endsection
