<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'Dashboard Admin - SMK YPC')</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      display: flex;
      min-height: 100vh;
      background-color: #f8f9fa;
    }
    .sidebar {
      width: 250px;
      background: #1d3596;
      color: white;
      padding: 20px 0;
      display: flex;
      flex-direction: column;
      position: fixed;
      height: 100%;
      transition: transform 0.3s ease-in-out;
      z-index: 1030;
    }
    .sidebar .brand {
      font-size: 20px;
      font-weight: bold;
      text-align: center;
      margin-bottom: 30px;
      color: white;
      text-decoration: none;
    }
    .sidebar .brand img {
      width: 60px;
      height: 60px;
      display: block;
      margin: 0 auto 10px;
    }
    .sidebar .nav-link {
      color: white;
      padding: 10px 20px;
      display: flex;
      align-items: center;
      gap: 10px;
    }
    .sidebar .nav-link:hover,
    .sidebar .nav-link.active {
      background: #0b5ed7;
      border-radius: 5px;
    }
    .logout-btn {
      margin: 20px;
    }
    .main-content {
      margin-left: 250px;
      padding: 20px;
      flex: 1;
      transition: margin-left 0.3s ease-in-out;
    }

    /* Responsive */
    @media (max-width: 992px) {
      .sidebar {
        transform: translateX(-100%);
        position: fixed;
      }
      .sidebar.show {
        transform: translateX(0);
      }
      .main-content {
        margin-left: 0;
      }
      .sidebar-toggle {
        display: inline-block;
        position: fixed;
        top: 15px;
        left: 15px;
        z-index: 1040;
      }
    }
  </style>
</head>
<body>
  <!-- Sidebar Toggle Button (untuk mobile) -->
  <button class="btn btn-primary sidebar-toggle d-lg-none">
    <i class="bi bi-list"></i>
  </button>

  <!-- Sidebar -->
  <div class="sidebar" id="sidebar">
    <a href="{{ url('/admin/home') }}" class="brand">
      <img src="{{ asset('assets/image/logo4.png') }}" alt="Logo SMK">
      SMK YPC Tasikmalaya
    </a>
    <nav class="nav flex-column">
      <a class="nav-link {{ request()->is('admin/home') ? 'active' : '' }}" href="{{ url('/admin/home') }}">
        <i class="bi bi-house-door-fill"></i> Dashboard
      </a>
      <a class="nav-link {{ request()->is('/admin/profil-sekolah') ? 'active' : '' }}" href="{{ url('/admin/profil-sekolah') }}">
        <i class="bi bi-building"></i> Profil Sekolah
      </a>
      <a class="nav-link {{ request()->is('admin/eskul') ? 'active' : '' }}" href="{{ url('/admin/eskul') }}">
        <i class="bi bi-bookmark-star-fill"></i> Ekstrakurikuler
      </a>
      <a class="nav-link {{ request()->is('admin/berita') ? 'active' : '' }}" href="{{ url('/admin/berita') }}">
        <i class="bi bi-newspaper"></i> Berita
      </a>
     <a class="nav-link {{ request()->is('admin/galeri') ? 'active' : '' }}" href="{{ url('/admin/galeri') }}">
      <i class="bi bi-images"></i> Galeri
    </a>


      <a class="nav-link {{ request()->is('admin/murid') ? 'active' : '' }}" href="{{ url('/admin/murid') }}">
        <i class="bi bi-people-fill"></i> Data Murid
      </a>
      <a class="nav-link {{ request()->is('admin/guru') ? 'active' : '' }}" href="{{ url('/admin/guru') }}">
        <i class="bi bi-person-badge-fill"></i> Data Guru
      </a>
    </nav>

    <!-- Logout -->
    <div class="logout-btn mt-auto">
    <form action="{{ route('logout') }}" method="POST">
      @csrf
      <button type="submit" class="btn btn-danger w-100 d-flex align-items-center justify-content-center gap-2">
        <i class="bi bi-box-arrow-right"></i> Logout
      </button>
    </form>
    </div>
  </div>

  <!-- Konten -->
  <div class="main-content">
    @yield('content')
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    const sidebarToggle = document.querySelector('.sidebar-toggle');
    const sidebar = document.getElementById('sidebar');
    sidebarToggle.addEventListener('click', () => {
      sidebar.classList.toggle('show');
    });
  </script>
</body>
</html>
