@extends('menuUtama')

@section('content')
<div class="container mt-4">

    <!-- Statistik Jumlah Ekstrakurikuler -->
    <div class="row mb-4">
        <div class="col-12 col-md-4 mx-auto animate-fade-up" style="animation-delay:0.2s;">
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
        <div class="col-md-6 mx-auto animate-fade-up" style="animation-delay:0.4s;">
            <input type="text" id="searchEskul" class="form-control" placeholder="Cari ekstrakurikuler...">
        </div>
    </div>

    <!-- Daftar Ekstrakurikuler -->
    <div class="row g-4" id="ekskulContainer">
        @forelse ($ekskuls as $index => $ekskul)
            <div class="col-md-4 eskul-item animate-fade-up" style="animation-delay: {{ 0.2 + $index * 0.2 }}s;">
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
<footer class="text-white pt-5 pb-3 mt-5" style="background-color: #1d3596;">
    <div class="container">
        <div class="row">
            <div class="col-md-4 mb-4">
                <h5 class="fw-bold mb-3">Tentang SMK YPC</h5>
                <p>SMK YPC Tasikmalaya berkomitmen mencetak generasi muda yang siap belajar, siap berusaha, dan siap sukses.</p>
                <p class="mb-0">Jl. Raya Tasikmalaya No.123, Tasikmalaya, Jawa Barat</p>
                <p>Email: info@smkypc-tasikmalaya.sch.id | Telp: (0265) 123456</p>
            </div>
            <div class="col-md-4 mb-4">
                <h5 class="fw-bold mb-3">Navigasi Cepat</h5>
                <ul class="list-unstyled">
                    <li><a href="{{ route('home') }}" class="text-white text-decoration-none">Beranda</a></li>
                    <li><a href="{{ route('profil') }}" class="text-white text-decoration-none">Profil</a></li>
                    <li><a href="{{ route('galeri.publik') }}" class="text-white text-decoration-none">Galeri</a></li>
                    <li><a href="{{ route('ekstrakurikuler') }}" class="text-white text-decoration-none">Ekstrakurikuler</a></li>
                </ul>
            </div>
            <div class="col-md-4 mb-4">
                <h5 class="fw-bold mb-3">Ikuti Kami</h5>
                <div class="d-flex gap-3">
                    <a href="#" class="text-white fs-5"><i class="bi bi-facebook"></i></a>
                    <a href="#" class="text-white fs-5"><i class="bi bi-twitter"></i></a>
                    <a href="#" class="text-white fs-5"><i class="bi bi-instagram"></i></a>
                    <a href="#" class="text-white fs-5"><i class="bi bi-youtube"></i></a>
                </div>
                <p class="mt-3">&copy; {{ date('Y') }} SMK YPC Tasikmalaya. All Rights Reserved.</p>
            </div>
        </div>
    </div>
</footer>

<style>
/* Hover Card */
.hover-card {
    transition: transform 0.3s, box-shadow 0.3s;
}
.hover-card:hover {
    transform: scale(1.03);
    box-shadow: 0 15px 30px rgba(0,0,0,0.3);
}

/* Card Overlay */
.card .overlay {
    position: absolute;
    bottom: 0;
    left: 0;
    width: 100%;
    background: linear-gradient(to top, rgba(0,0,0,0.7), transparent);
    color: white;
    border-radius: 0 0 10px 10px;
}

/* Card Radius */
.card {
    border-radius: 10px;
}

/* Card Image */
.card-img {
    width: 100%;
}

/* Animasi Fade Up */
.animate-fade-up {
    opacity: 0;
    transform: translateY(30px);
    animation: fadeUp 0.8s ease forwards;
}
@keyframes fadeUp {
    0% { opacity: 0; transform: translateY(30px); }
    100% { opacity: 1; transform: translateY(0); }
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
