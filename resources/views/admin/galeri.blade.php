@extends('admin.menuadmin')

@section('content')
<div class="container mt-5">

    <h2 class="mb-4 text-primary">Galeri Sekolah</h2>

    <div class="card shadow-sm">
        <div class="card-body">
            <!-- Tombol CRUD -->
            <div class="mb-3">
                <a href="{{ route('admin.galeri.create') }}" class="btn btn-primary me-2">Tambah Galeri</a>
            </div>
            <table class="table table-striped table-bordered" id="galeriTable">
                <thead class="table-primary">
                    <tr>
                        <th>No</th>
                        <th>Judul</th>
                        <th>Keterangan</th>
                        <th>File</th>
                        <th>Kategori</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($galeris as $index => $item)
                    <tr>
                        <td>{{ $index+1 }}</td>
                        <td>{{ $item->judul }}</td>
                        <td>{{ $item->keterangan }}</td>
                        <td>
                            @if($item->kategori == 'Foto')
                                <img src="{{ asset($item->file) }}" width="100">
                            @else
                                <video width="150" controls>
                                    <source src="{{ asset($item->file) }}" type="video/mp4">
                                </video>
                            @endif
                        </td>
                        <td>{{ $item->kategori }}</td>
                        <td>{{ $item->tanggal }}</td>
                        <td>
                            <a href="{{ route('admin.galeri.edit',$item->id_galeri) }}" class="btn btn-warning btn-sm">Edit</a>
                            <form action="{{ route('admin.galeri.destroy',$item->id_galeri) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- DataTables -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<script>
$(document).ready(function() {
    $('#galeriTable').DataTable();
});
</script>
@endsection