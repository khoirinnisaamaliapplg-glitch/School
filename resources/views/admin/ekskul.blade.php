@extends('admin.menuadmin')

@section('content')
<div class="container mt-5">

    <h2 class="mb-4 text-primary">Daftar Ekstrakurikuler</h2>

    <div class="card shadow-sm">
        <div class="card-body">
            <!-- Tombol Tambah -->
            <div class="mb-3">
                <a href="{{ route('admin.eskul.create') }}" class="btn btn-primary me-2">
                    <i class="bi bi-plus-circle"></i> Tambah Ekstrakurikuler
                </a>
            </div>

            <table class="table table-striped table-bordered" id="eskulTable">
                <thead class="table-primary">
                    <tr>
                        <th>No</th>
                        <th>Gambar</th>
                        <th>Nama Ekstrakurikuler</th>
                        <th>Pembina</th>
                        <th>Jadwal Latihan</th>
                        <th>Deskripsi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($ekskuls as $index => $ekskul)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>
                                @if($ekskul->gambar)
                                    <img src="{{ asset('storage/' . $ekskul->gambar) }}" 
                                         alt="{{ $ekskul->nama_eskul }}" 
                                         width="70" 
                                         class="rounded">
                                @endif
                            </td>
                            <td>{{ $ekskul->nama_eskul }}</td>
                            <td>{{ $ekskul->pembina }}</td>
                            <td>{{ $ekskul->jadwal_latihan }}</td>
                            <td class="text-start">{{ Str::limit($ekskul->deskripsi, 100) }}</td>
                            <td>
                                <a href="{{ route('admin.eskul.edit', $ekskul->id_eskul) }}" class="btn btn-warning btn-sm">Edit</a>
                                <form action="{{ route('admin.eskul.destroy', $ekskul->id_eskul) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus ekstrakurikuler ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center">Belum ada data ekstrakurikuler</td>
                        </tr>
                    @endforelse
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
    $('#eskulTable').DataTable();
});
</script>
@endsection
