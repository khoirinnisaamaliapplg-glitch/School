@extends('operator.menuOperator')

@section('content')
<div class="container mt-4">
    <!-- <h2>Daftar Berita</h2>
    <a href="{{ route('operator.berita-create') }}" class="btn btn-primary mb-3">Tambah Berita</a> -->

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Judul</th>
                <th>Tanggal</th>
                <th>Gambar</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($beritas as $b)
            <tr>
                <td>{{ $b->judul }}</td>
                <td>{{ $b->tanggal }}</td>
                <td>
                    @if($b->gambar)
                        <img src="{{ asset('storage/'.$b->gambar) }}" width="100" alt="gambar">
                    @endif
                </td>
                <td>
                    <a href="{{ route('operator.berita-edit', $b->id_berita) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('operator.berita.destroy', $b->id_berita) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm" onclick="return confirm('Hapus berita ini?')">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
