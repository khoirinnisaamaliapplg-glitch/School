@extends('menuUtama')

@section('content')
<div class="container-fluid p-0">

    <!-- Statistik Jumlah Guru -->
    <div class="row mb-4 justify-content-center">
        <div class="col-12 col-md-6 col-lg-4">
            <div class="card border-0 shadow-sm text-white text-center hover-scale" style="background-color: #1d3596;">
                <div class="card-body py-4">
                    <h5 class="card-title fs-6 fw-semibold">Jumlah Guru</h5>
                    <h2 class="display-5 fw-bold">{{ $gurus->count() }}</h2>
                    <p class="card-text">Guru aktif di sekolah</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabel Guru -->
    <div class="card border-0 shadow-sm p-3 mb-4 bg-light bg-opacity-75">
        <h4 class="fw-semibold mb-3 text-primary">Daftar Guru</h4>
        <div class="table-responsive">
            <table class="table table-hover align-middle" id="guruTable">
                <thead class="table-header-blue text-white">
                    <tr>
                        <th>No</th>
                        <th>Foto</th>
                        <th>Nama Guru</th>
                        <th>NIP</th>
                        <th>Mata Pelajaran</th>
                        <th>Tahun Masuk</th>
                        <th>Email</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($gurus as $index => $guru)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>
                            <img src="{{ asset('storage/' . $guru->foto) }}" 
                                 alt="{{ $guru->nama_guru }}" 
                                 width="60" height="60"
                                 class="img-fluid foto-guru border border-2 border-primary-subtle">
                        </td>
                        <td>{{ $guru->nama_guru }}</td>
                        <td>{{ $guru->nip ?? '-' }}</td>
                        <td>{{ $guru->mapel ?? '-' }}</td>
                        <td>{{ $guru->tahun_masuk ?? '-' }}</td>
                        <td class="text-break">{{ $guru->email ?? '-' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted">Belum ada data guru.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

<!-- Styling -->
<style>
/* Hover card animasi */
.hover-scale {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.hover-scale:hover {
    transform: translateY(-5px) scale(1.03);
    box-shadow: 0 10px 20px rgba(0,0,0,0.15);
}

/* Warna header tabel biru transparan */
.table-header-blue {
    background-color: rgba(29, 53, 150, 0.85) !important;
}

/* Efek hover lembut untuk baris tabel */
.table-hover tbody tr:hover {
    background-color: rgba(29, 53, 150, 0.1);
    transition: background-color 0.3s ease;
}

/* Foto kotak dengan sudut lembut */
.foto-guru {
    object-fit: cover;
    border-radius: 8px; /* sudut sedikit membulat */
}

/* Penyesuaian font responsif */
@media (max-width: 768px) {
    table th, table td {
        font-size: 0.85rem;
        white-space: nowrap;
    }
}
</style>

<!-- DataTables -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script>
$(document).ready(function () {
    $('#guruTable').DataTable({
        responsive: true,   
        autoWidth: false,
        language: {
            url: "//cdn.datatables.net/plug-ins/1.13.6/i18n/id.json"
        }
    });
});
</script>
@endsection
