@extends('operator.menuOperator')

@section('content')
<div class="container mt-5">
    <h2 class="mb-4 text-primary">Edit Galeri</h2>

    <div class="card shadow-sm">
        <div class="card-body">
           <form action="{{ route('operator.galeri.update', $galeri->id_galeri) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="judul" class="form-label">Judul</label>
                    <input type="text" name="judul" class="form-control" value="{{ $galeri->judul }}" required>
                </div>

                <div class="mb-3">
                    <label for="keterangan" class="form-label">Keterangan</label>
                    <input type="text" name="keterangan" class="form-control" value="{{ $galeri->keterangan }}">
                </div>

                <div class="mb-3">
                    <label for="file" class="form-label">File</label><br>
                    @if($galeri->file)
                        <small class="text-muted">File sekarang: {{ $galeri->file }}</small><br>
                        @if($galeri->kategori == 'Foto')
                            <img src="{{ asset($galeri->file) }}" width="120" class="mb-2">
                        @else
                            <video width="150" controls>
                                <source src="{{ asset($galeri->file) }}" type="video/mp4">
                            </video>
                        @endif
                    @endif
                    <input type="file" name="file" class="form-control mt-2">
                </div>

                <div class="mb-3">
                    <label for="kategori" class="form-label">Kategori</label>
                    <select name="kategori" class="form-control" required>
                        <option value="Foto" {{ $galeri->kategori == 'Foto' ? 'selected' : '' }}>Foto</option>
                        <option value="Video" {{ $galeri->kategori == 'Video' ? 'selected' : '' }}>Video</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="tanggal" class="form-label">Tanggal</label>
                    <input type="date" name="tanggal" class="form-control" value="{{ $galeri->tanggal }}" required>
                </div>

                <button type="submit" class="btn btn-primary">Update</button>
                <a href="{{ route('operator.galeri') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</div>
@endsection
