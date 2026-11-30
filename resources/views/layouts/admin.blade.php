<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - @yield('title')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        /* --- RESET & LAYOUT DASAR (FLEXBOX) --- */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f6f9;
            margin: 0;
            overflow-x: hidden;
        }

        .admin-wrapper {
            display: flex;
            min-height: 100vh; /* Memastikan layout minimal setinggi layar */
        }

        /* --- SIDEBAR KIRI --- */
        .sidebar {
            width: 260px;
            background-color: #8d1117; /* Merah Bawaslu */
            flex-shrink: 0;
            display: flex;
            flex-direction: column;
            /* Membuat sidebar menempel (sticky) saat di-scroll */
            position: sticky;
            top: 0;
            height: 100vh;
            overflow-y: auto; 
        }

        .sidebar-brand {
            padding: 24px 20px;
            text-align: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .sidebar-brand h4 {
            color: #fff;
            font-weight: 700;
            font-size: 20px;
            margin: 0;
            letter-spacing: 0.5px;
        }

        .sidebar-menu {
            padding: 20px 15px;
            flex-grow: 1;
        }

        .sidebar-menu .nav-link {
            color: rgba(255, 255, 255, 0.8);
            padding: 12px 15px;
            border-radius: 6px;
            margin-bottom: 5px;
            font-size: 15px;
            font-weight: 500;
            display: flex;
            align-items: center;
            transition: all 0.2s ease;
        }

        .sidebar-menu .nav-link i {
            margin-right: 12px;
            font-size: 18px;
        }

        .sidebar-menu .nav-link:hover {
            background-color: rgba(255, 255, 255, 0.1);
            color: #fff;
        }

        .sidebar-menu .nav-link.active {
            background-color: #fff;
            color: #8d1117; /* Teks merah saat aktif */
            font-weight: 700;
        }

        /* Tombol Logout */
        .logout-wrapper {
            padding: 20px 15px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }

        .btn-logout {
            width: 100%;
            background: transparent;
            color: #ffb3b3;
            border: 1px solid #ffb3b3;
            padding: 10px 15px;
            border-radius: 6px;
            text-align: left;
            font-weight: 600;
            display: flex;
            align-items: center;
            transition: 0.2s;
        }

        .btn-logout i {
            margin-right: 10px;
        }

        .btn-logout:hover {
            background-color: #dc3545;
            color: #fff;
            border-color: #dc3545;
        }

        /* --- MAIN CONTENT KANAN --- */
        .main-content {
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            min-width: 0; /* Mencegah tabel merusak layout flex */
        }

        .navbar-top {
            background-color: #fff;
            padding: 15px 30px;
            border-bottom: 1px solid #e0e0e0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .navbar-title {
            font-size: 18px;
            font-weight: 700;
            color: #333;
            margin: 0;
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .user-name {
            font-size: 14px;
            font-weight: 600;
            color: #555;
        }

        .profile-avatar {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #e0e0e0;
        }

        .content-body {
            padding: 30px;
            flex-grow: 1;
        }

        /* --- GLOBAL STYLING (Biar Konsisten) --- */
        .card {
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.02);
        }
        .card-header {
            background-color: #f8f9fa;
            border-bottom: 1px solid #e0e0e0;
            padding: 15px 20px;
            font-weight: 600;
        }
    </style>
</head>
<body>

<div class="admin-wrapper">
    
    <!-- ========== SIDEBAR ========== -->
    <div class="sidebar">
        <div class="sidebar-brand">
            <h4><i class="bi bi-shield-lock me-2"></i>Admin Panel</h4>
        </div>

        <nav class="sidebar-menu flex-column">
            <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" 
               href="{{ route('admin.dashboard') }}">
                <i class="bi bi-grid-1x2-fill"></i> Dashboard
            </a>
            <a class="nav-link {{ request()->routeIs('admin.pegawai.*') ? 'active' : '' }}" 
               href="{{ route('admin.pegawai.index') }}">
                <i class="bi bi-people-fill"></i> Pegawai
            </a>
            <a class="nav-link {{ request()->routeIs('admin.absensi.*') ? 'active' : '' }}" 
               href="{{ route('admin.absensi.index') }}">
                <i class="bi bi-calendar-check-fill"></i> Absensi
            </a>
            <a class="nav-link {{ request()->routeIs('admin.laporan.*') ? 'active' : '' }}" 
               href="{{ route('admin.laporan.index') }}">
                <i class="bi bi-file-earmark-text-fill"></i> Laporan
            </a>
            <a class="nav-link {{ request()->routeIs('admin.setting.*') ? 'active' : '' }}" 
               href="{{ route('admin.setting.index') }}">
                <i class="bi bi-gear-fill"></i> Pengaturan
            </a>
            <a class="nav-link {{ request()->routeIs('admin.profile.*') ? 'active' : '' }}" 
               href="{{ route('admin.profile.index') }}">
                <i class="bi bi-person-circle"></i> Profil
            </a>
        </nav>

        <div class="logout-wrapper">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn-logout">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </button>
            </form>
        </div>
    </div>

    <!-- ========== MAIN CONTENT ========== -->
    <div class="main-content">
        
        <!-- Navbar Top -->
        <div class="navbar-top">
            <h5 class="navbar-title">@yield('title', 'Dashboard')</h5>
            <div class="user-profile">
                <span class="user-name">{{ auth()->user()->name ?? 'Admin' }}</span>
                @if(auth()->user()->foto_profil)
                    <img src="{{ asset('storage/' . auth()->user()->foto_profil) }}" class="profile-avatar" alt="User">
                @else
                    <div class="profile-avatar bg-secondary d-flex align-items-center justify-content-center text-white" style="font-weight:bold;">
                        {{ substr(auth()->user()->name ?? 'A', 0, 1) }}
                    </div>
                @endif
            </div>
        </div>

        <!-- Content Body -->
        <div class="content-body">
            <!-- Flash Messages -->
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle me-1"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-circle me-1"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-circle me-1"></i> 
                    @foreach($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>