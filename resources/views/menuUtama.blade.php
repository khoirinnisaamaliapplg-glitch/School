<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SMK YPC Tasikmalaya</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
            font-family: 'Segoe UI', sans-serif;
            background-color: #f5f5f5;
        }

        /* Navbar selalu di atas */
        .navbar {
            background-color: #1d3596;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            z-index: 1000;
            box-shadow: 0 2px 8px rgba(0,0,0,0.15);
        }

        .navbar-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: bold;
            color: white;
        }

        .navbar-brand img {
            width: 40px;
            height: 40px;
            object-fit: contain;
        }

        .navbar-nav .nav-link {
            color: white !important;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .navbar-nav .nav-link.active {
            font-weight: 600;
            background-color: #2b47b7;
            border-radius: 6px;
            padding-left: 10px;
            padding-right: 10px;
        }

        /* Konten tidak ketutupan navbar */
        .content {
            padding-top: 70px; /* tinggi navbar */
            padding-left: 40px;
            padding-right: 40px;
            padding-bottom: 40px;
        }

        .content.no-padding {
            padding: 70px 0 0; /* tanpa padding kiri-kanan */
        }

        .card-header {
            background-color: #1d3596;
            color: white;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{ route('home') }}">
                <img src="{{ asset('assets/image/logo4.png') }}" alt="Logo SMK">
                SMK YPC Tasikmalaya
            </a>
            <button class="navbar-toggler text-white" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <i class="bi bi-list"></i>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">
                            <i class="bi bi-house-door-fill"></i> Beranda
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('profil') ? 'active' : '' }}" href="{{ route('profil') }}">
                            <i class="bi bi-building"></i> Profil Sekolah
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('/ekstrakurikuler') ? 'active' : '' }}" href="{{ route('ekstrakurikuler') }}">
                            <i class="bi bi-bookmark-star-fill"></i> Ekstrakurikuler
                        </a>
                    </li>
                    <li class="nav-item">
                       <a class="nav-link {{ request()->routeIs('galeri.publik') ? 'active' : '' }}" href="{{ route('galeri.publik') }}">
                            <i class="bi bi-images"></i> Galeri
                        </a>
                    </li>
                    {{-- <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('jumlah.murid') ? 'active' : '' }}" href="{{ route('jumlah.murid') }}">
                            <i class="bi bi-people-fill"></i> Jumlah Siswa
                        </a>
                    </li> --}}
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('total-guru') ? 'active' : '' }}" href="{{ route('jumlah.guru') }}">
                            <i class="bi bi-person-badge-fill"></i> Jumlah Guru
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Konten -->
    <div class="content @yield('content-class')">
        @yield('content')
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
