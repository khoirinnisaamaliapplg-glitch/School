@extends('menuUtama')

@section('content')
<div class="container mt-4">

    <!-- Banner -->
    <div class="banner position-relative mb-4">
        <img src="{{ asset('assets/image/banner.jpg') }}" class="w-100" style="max-height: 400px; object-fit: cover;" alt="Banner Ekstrakurikuler">
        <div class="position-absolute top-50 start-50 translate-middle text-center text-white banner-overlay">
            <h1 class="fw-bold">Daftar Ekstrakurikuler SMK YPC Tasikmalaya</h1>
            <p class="fs-5">Kegiatan ekstrakurikuler aktif di sekolah</p>
        </div>
    </div>

    <!-- Statistik Jumlah Ekstrakurikuler -->
    <div class="row mb-4">
        <div class="col-12 col-md-4 mx-auto">
            <div class="card border-0 shadow-sm text-white text-center" style="background-color: #1d3596;">
                <div class="card-body py-4">
                    <h5 class="card-title fs-5 fw-semibold">Jumlah Ekstrakurikuler</h5>
                    <h2 class="display-4 fw-bold">{{ $ekskuls?->count() ?? 0 }}</h2>

                    <p class="card-text">Ekstrakurikuler aktif di sekolah</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Pencarian -->
    <div class="row mb-4">
        <div class="col-md-6 mx-auto">
            <input type="text" id="searchEskul" class="form-control" placeholder="Cari ekstrakurikuler...">
        </div>
    </div>

    <!-- Daftar Ekstrakurikuler -->
    <div class="row g-4" id="ekskulContainer">
        @forelse ($ekskuls as $ekskul)
            <div class="col-md-4 eskul-item">
                <div class="card shadow-sm h-100 overflow-hidden hover-card position-relative">
                    <div class="card-img" style="background: url('{{ asset('storage/' . $ekskul->gambar) }}') center/cover no-repeat; height: 400px; border-radius: 10px;"></div>
                    <div class="overlay p-3">
                        <h5 class="card-title text-white">{{ $ekskul->nama_eskul }}</h5>
                        <p class="text-white mb-1"><strong>Pembina:</strong> {{ $ekskul->pembina }}</p>
                        <p class="text-white mb-1"><strong>Jadwal:</strong> {{ $ekskul->jadwal_latihan }}</p>
                        <p class="text-white small">{{ $ekskul->deskripsi }}</p>
                    </div>
                </div>
            </div>
        @empty
            <p class="text-center">Belum ada data ekstrakurikuler.</p>
        @endforelse
    </div>
</div>

<style>
.hover-card {
    transition: transform 0.3s, box-shadow 0.3s;
}
.hover-card:hover {
    transform: scale(1.03);
    box-shadow: 0 15px 30px rgba(0,0,0,0.3);
}
.card .overlay {
    position: absolute;
    bottom: 0;
    left: 0;
    width: 100%;
    background: linear-gradient(to top, rgba(0,0,0,0.7), transparent);
    color: white;
    border-radius: 0 0 10px 10px;
}
.card {
    border-radius: 10px;
}
.card-img {
    width: 100%;
}
</style>

<script>
document.getElementById('searchEskul').addEventListener('keyup', function() {
    let filter = this.value.toLowerCase();
    let items = document.querySelectorAll('.eskul-item');
    items.forEach(function(item) {
        let title = item.querySelector('.card-title').textContent.toLowerCase();
        if (title.includes(filter)) {
            item.style.display = '';
        } else {
            item.style.display = 'none';
        }
    });
});
</script>

@endsection
