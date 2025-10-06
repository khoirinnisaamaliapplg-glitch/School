@extends('admin.menuadmin')

@section('content')
<div class="container mt-5">

    <h2 class="mb-4 text-primary">Daftar Berita</h2>

    <div class="card shadow-sm">
        <div class="card-body">
            <!-- Tombol Tambah -->
            <div class="mb-3">
                <a href="{{ route('admin.berita.create') }}" class="btn btn-primary me-2">
                    <i class="bi bi-plus-circle"></i> Tambah Berita
                </a>
            </div>

            <table class="table table-striped table-bordered" id="beritaTable">
                <thead class="table-primary">
                    <tr>
                        <th>No</th>
                        <th>Judul</th>
                        <th>Tanggal</th>
                        <th>Gambar</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($beritas as $index => $b)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $b->judul }}</td>
                        <td>{{ \Carbon\Carbon::parse($b->tanggal)->format('d M Y') }}</td>
                        <td>
                            @if($b->gambar)
                                <img src="{{ asset('storage/'.$b->gambar) }}" width="100" class="rounded">
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('admin.berita.edit', $b->id_berita) }}" class="btn btn-warning btn-sm">Edit</a>
                            <form action="{{ route('admin.berita.destroy', $b->id_berita) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus berita ini?')">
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
    $('#beritaTable').DataTable();
});
</script>
@endsection
