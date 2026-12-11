<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - @yield('title')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    <style>
        /* --- RESET & LAYOUT DASAR --- */
        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f6f9;
            margin: 0;
            overflow-x: hidden;
        }

        .admin-wrapper {
            display: block;
            min-height: 100vh;
            width: 100%;
        }

        /* --- SIDEBAR KIRI --- */
        .sidebar {
            width: 260px;
            background-color: #8d1117;

            display: flex;
            flex-direction: column;

            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;

            height: 100vh;
            height: 100dvh;

            z-index: 1050;

            overflow-y: auto;
            overflow-x: hidden;

            overscroll-behavior-y: contain;
            -webkit-overflow-scrolling: touch;

            scrollbar-width: thin;
            scrollbar-color: rgba(255,255,255,0.4) transparent;
        }

        .sidebar::-webkit-scrollbar {
            width: 6px;
        }

        .sidebar::-webkit-scrollbar-track {
            background: transparent;
        }

        .sidebar::-webkit-scrollbar-thumb {
            background: rgba(255,255,255,0.35);
            border-radius: 10px;
        }

        .sidebar-brand {
            padding: 24px 20px;
            text-align: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            flex-shrink: 0;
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
            flex: 1 0 auto;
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
            color: #8d1117;
            font-weight: 700;
        }

        /* --- LOGOUT --- */
        .logout-wrapper {
            padding: 20px 15px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            flex-shrink: 0;
            margin-top: auto;
        }

        .logout-wrapper form {
            margin: 0;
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
            margin-left: 260px;
            min-height: 100vh;
            min-width: 0;
            display: flex;
            flex-direction: column;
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
            flex-shrink: 0;
        }

        .content-body {
            padding: 30px;
            flex-grow: 1;
            min-width: 0;
            height: auto;
            overflow: visible;
        }
        /* =========================
   ANIMASI KONTEN ADMIN
========================= */

.content-body {
    animation: adminPageEnter 0.3s ease-out both;
}

@keyframes adminPageEnter {
    from {
        opacity: 0;
        transform: translateY(8px);
    }

    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Animasi kartu dashboard */
.content-body .card {
    transition:
        transform 0.2s ease,
        box-shadow 0.2s ease;
}

.content-body .card:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 14px rgba(0, 0, 0, 0.06);
}

/* Animasi tombol */
.content-body .btn {
    transition:
        background-color 0.2s ease,
        border-color 0.2s ease,
        color 0.2s ease,
        transform 0.2s ease;
}

.content-body .btn:hover {
    transform: translateY(-1px);
}

/* Animasi menu sidebar */
.sidebar-menu .nav-link {
    transition:
        background-color 0.2s ease,
        color 0.2s ease;
}

/* Animasi tombol logout */
.btn-logout {
    transition:
        background-color 0.2s ease,
        color 0.2s ease,
        border-color 0.2s ease;
}

/* Hormati pengaturan pengurangan animasi */
@media (prefers-reduced-motion: reduce) {
    .content-body,
    .content-body .card,
    .content-body .btn,
    .sidebar-menu .nav-link,
    .btn-logout {
        animation: none !important;
        transition: none !important;
        transform: none !important;
    }
}

        /* --- GLOBAL STYLING --- */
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

        /* --- TOMBOL MENU MOBILE --- */
        .mobile-menu-toggle {
            display: none;
            border: 0;
            background: transparent;
            color: #8d1117;
            font-size: 26px;
            padding: 0;
            cursor: pointer;
            line-height: 1;
        }

        /* --- OVERLAY SIDEBAR MOBILE --- */
        .sidebar-overlay {
            display: none;
        }

        /* --- RESPONSIVE TABLET DAN MOBILE --- */
        @media (max-width: 767.98px) {

            .admin-wrapper {
                display: block;
                min-height: 100vh;
            }

            .sidebar {
                position: fixed;
                top: 0;
                left: 0;
                bottom: 0;

                width: 260px;
                max-width: 85vw;

                height: 100vh;
                height: 100dvh;

                z-index: 1050;

                transform: translateX(-100%);
                transition: transform 0.25s ease;

                overflow-y: auto;
                overflow-x: hidden;

                overscroll-behavior-y: contain;
                -webkit-overflow-scrolling: touch;
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .sidebar-overlay {
                position: fixed;
                inset: 0;
                background: rgba(0, 0, 0, 0.4);
                z-index: 1040;
            }

            .sidebar-overlay.show {
                display: block;
            }

            .main-content {
                width: 100%;
                margin-left: 0;
                min-width: 0;
            }

            .navbar-top {
                padding: 12px 16px;
                gap: 12px;
            }

            .mobile-menu-toggle {
                display: block;
                flex-shrink: 0;
            }

            .navbar-title {
                font-size: 16px;
                min-width: 0;
                flex: 1;
                overflow-wrap: anywhere;
            }

            .user-profile {
                gap: 7px;
                flex-shrink: 0;
            }

            .user-name {
                font-size: 12px;
                max-width: 90px;
                overflow: hidden;
                text-overflow: ellipsis;
                white-space: nowrap;
            }

            .profile-avatar {
                width: 32px;
                height: 32px;
            }

            .content-body {
                padding: 16px;
                min-width: 0;
            }

            .content-body .row {
                --bs-gutter-x: 1rem;
            }

            .content-body .table-responsive {
                overflow-x: auto;
                -webkit-overflow-scrolling: touch;
            }

            .content-body img {
                max-width: 100%;
            }
        }

        /* --- RESPONSIVE HP KECIL --- */
        @media (max-width: 380px) {

            .navbar-top {
                padding: 10px 12px;
                gap: 8px;
            }

            .content-body {
                padding: 12px;
            }

            .user-name {
                max-width: 65px;
            }
        }
    </style>
</head>

<body>

<div class="admin-wrapper">

    <!-- ========== SIDEBAR ========== -->
    <div class="sidebar">

        <div class="sidebar-brand">
            <h4>
                <i class="bi bi-shield-lock me-2"></i>Admin Panel
            </h4>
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
                <i class="bi bi-calendar-check-fill"></i> Presensi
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

            <button type="button"
                    class="mobile-menu-toggle"
                    id="mobileMenuToggle"
                    aria-label="Buka menu"
                    aria-expanded="false">
                <i class="bi bi-list"></i>
            </button>

            <h5 class="navbar-title">
                @yield('title', 'Dashboard')
            </h5>

            <div class="user-profile">

                <span class="user-name">
                    {{ auth()->user()->name ?? 'Admin' }}
                </span>

                @if(auth()->user()->foto_profil)
                    <img src="{{ asset('storage/' . auth()->user()->foto_profil) }}"
                         class="profile-avatar"
                         alt="User">
                @else
                    <div class="profile-avatar bg-secondary d-flex align-items-center justify-content-center text-white"
                         style="font-weight:bold;">
                        {{ substr(auth()->user()->name ?? 'A', 0, 1) }}
                    </div>
                @endif

            </div>
        </div>

        <!-- Content Body -->
        <div class="content-body">
            @yield('content')
        </div>

    </div>
</div>

<!-- Overlay Sidebar -->
<div class="sidebar-overlay" id="sidebarOverlay"></div>

<!-- Notifikasi -->
@include('components.app-notifications')

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- JavaScript Responsive Sidebar -->
<script>
document.addEventListener('DOMContentLoaded', function () {

    const toggle = document.getElementById('mobileMenuToggle');
    const sidebar = document.querySelector('.sidebar');
    const overlay = document.getElementById('sidebarOverlay');

    if (!toggle || !sidebar || !overlay) {
        return;
    }

    function openMenu() {
        sidebar.classList.add('show');
        overlay.classList.add('show');
        toggle.setAttribute('aria-expanded', 'true');
        document.body.style.overflow = 'hidden';
    }

    function closeMenu() {
        sidebar.classList.remove('show');
        overlay.classList.remove('show');
        toggle.setAttribute('aria-expanded', 'false');
        document.body.style.overflow = '';
    }

    toggle.addEventListener('click', function () {

        if (sidebar.classList.contains('show')) {
            closeMenu();
        } else {
            openMenu();
        }

    });

    overlay.addEventListener('click', closeMenu);

    sidebar.querySelectorAll('.nav-link').forEach(function (link) {
        link.addEventListener('click', closeMenu);
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            closeMenu();
        }
    });

    window.addEventListener('resize', function () {
        if (window.innerWidth > 767.98) {
            closeMenu();
        }
    });

});
</script>

@include('components.sensi-brand')

</body>
</html>