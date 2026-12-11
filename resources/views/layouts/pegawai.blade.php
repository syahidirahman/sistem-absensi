<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'E-presensi Pegawai - BAWASLU')</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --bawaslu-orange: #f26522;
            --bawaslu-orange-hover: #d95318;
            --bawaslu-red: #8d1117;
            --bawaslu-navy: #1b2636;
            --bawaslu-dark-blue: #263449;
            --bawaslu-gold: #d49a26;
            --bawaslu-bg: #f0f2f5;
        }

        * {
            box-sizing: border-box;
        }

        html {
            min-height: 100%;
            margin: 0 !important;
            padding: 0 !important;
            scroll-padding-top: 0;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--bawaslu-bg);
            min-height: 100vh;
            margin: 0 !important;
            padding: 0 !important;
            display: flex;
            flex-direction: column;
            color: #172033;
        }

        /* =========================
           NAVBAR UTAMA
        ========================= */

        .navbar-bawaslu {
            background-color: var(--bawaslu-red) !important;
            border-bottom: 3px solid var(--bawaslu-orange);
            box-shadow: none;
            padding: 12px 0;

            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            width: 100%;
            z-index: 1030;
            margin: 0 !important;
        }

        .navbar-bawaslu .navbar-brand {
            font-weight: 700;
            font-size: 1.1rem;
            color: #ffffff !important;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0;
            margin: 0;
        }

        /* Logo disembunyikan sesuai desain */
        .navbar-bawaslu .navbar-brand img {
            display: none !important;
        }

        .brand-text {
            display: flex;
            flex-direction: column;
            line-height: 1.2;
        }

        .brand-title {
            font-size: 15px;
            font-weight: 700;
            letter-spacing: 0.5px;
            color: #ffffff;
        }

        .brand-sub {
            font-size: 11px;
            color: var(--bawaslu-gold);
            font-weight: 500;
        }

        /* =========================
           MENU NAVIGASI
        ========================= */

        .navbar-bawaslu .navbar-nav {
            align-items: center !important;
            gap: 8px !important;
        }

        .navbar-bawaslu .nav-item {
            display: flex;
            align-items: center;
        }

        .navbar-bawaslu .nav-link {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 40px;
            color: rgba(255, 255, 255, 0.9) !important;
            font-weight: 500;
            font-size: 13px;
            padding: 8px 14px !important;
            line-height: 1.4;
            border-radius: 7px;
            white-space: nowrap;
            transition: all 0.3s ease;
        }

        .navbar-bawaslu .nav-link:hover {
            color: #ffffff !important;
            background-color: rgba(255, 255, 255, 0.12);
        }

        .navbar-bawaslu .nav-link.active {
            color: #ffffff !important;
            background-color: #263449 !important;
        }

        /* =========================
           TOMBOL LOGOUT
        ========================= */

        .btn-logout {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 40px;
            width: auto !important;
            background: transparent;
            color: #ffffff !important;
            border: 1px solid #570b10;
            border-radius: 7px;
            padding: 8px 14px !important;
            font-size: 13px;
            font-weight: 500;
            line-height: 1.4;
            white-space: nowrap;
            text-align: center !important;
            margin: 0;
            transition: all 0.3s ease;
        }

        .btn-logout:hover {
            background: #6f0d13 !important;
            color: #ffffff !important;
            border-color: #570b10;
        }

        .navbar-bawaslu .nav-item form {
            display: flex;
            align-items: center;
            margin: 0;
        }

        /* =========================
           ALERT NOTIFIKASI
        ========================= */

        .custom-alert {
            border: none;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }

        /* =========================
           KONTEN UTAMA
        ========================= */

        body > .container.my-4 {
            flex: 1 0 auto;
            width: 100%;
            margin-top: 100px !important;
            margin-bottom: 20px !important;
        }

        /* =========================
   ANIMASI KONTEN PEGAWAI
========================= */

body > .container.my-4 {
    animation: pegawaiPageEnter 0.3s ease-out both;
}

@keyframes pegawaiPageEnter {
    from {
        opacity: 0;
        transform: translateY(8px);
    }

    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Animasi kartu */
body > .container.my-4 .card {
    transition:
        transform 0.2s ease,
        box-shadow 0.2s ease;
}

body > .container.my-4 .card:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 14px rgba(0, 0, 0, 0.06);
}

/* Animasi tombol */
body > .container.my-4 .btn {
    transition:
        background-color 0.2s ease,
        border-color 0.2s ease,
        color 0.2s ease,
        transform 0.2s ease;
}

body > .container.my-4 .btn:hover {
    transform: translateY(-1px);
}

/* Animasi navigasi */
.navbar-bawaslu .nav-link {
    transition:
        background-color 0.2s ease,
        color 0.2s ease;
}

/* Animasi logout */
.navbar-bawaslu .btn-logout {
    transition:
        background-color 0.2s ease,
        color 0.2s ease,
        border-color 0.2s ease;
}

/* Aksesibilitas */
@media (prefers-reduced-motion: reduce) {
    body > .container.my-4,
    body > .container.my-4 .card,
    body > .container.my-4 .btn,
    .navbar-bawaslu .nav-link,
    .navbar-bawaslu .btn-logout {
        animation: none !important;
        transition: none !important;
        transform: none !important;
    }
}
        /* =========================
           FOOTER
        ========================= */

        .footer-bawaslu {
            margin-top: auto;
            background-color: transparent;
            border-top: 0;
            padding: 20px 0;
            font-size: 11px;
            color: #718096;
        }

        .footer-bawaslu strong {
            color: #34445c;
            font-weight: 700;
        }

        /* =========================
           RESPONSIVE MOBILE
        ========================= */

        @media (max-width: 767.98px) {

            .navbar-bawaslu {
                padding: 10px 0;
            }

            .navbar-bawaslu .navbar-nav {
                align-items: stretch !important;
                gap: 6px !important;
                margin-top: 12px !important;
            }

            .navbar-bawaslu .nav-item {
                width: 100%;
            }

            .navbar-bawaslu .nav-link,
            .navbar-bawaslu .btn-logout {
                width: 100% !important;
                min-height: 40px;
                justify-content: flex-start;
                text-align: left !important;
                padding: 10px 12px !important;
            }

            .navbar-bawaslu .nav-item form {
                width: 100%;
            }

            body > .container.my-4 {
                margin-top: 90px !important;
                padding-left: 15px;
                padding-right: 15px;
            }

            .footer-bawaslu {
                font-size: 10px;
                padding: 15px 0;
            }
        }
    </style>
</head>

<body>

    <!-- Navbar BAWASLU -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-bawaslu">

        <div class="container">

            <a class="navbar-brand" href="{{ route('pegawai.dashboard') }}">

                <img src="{{ asset('images/logo-bawaslu.png') }}" alt="Logo BAWASLU">

                <div class="brand-text">
                    <span class="brand-title">SENSI - Sistem Presensi</span>
                    <span class="brand-sub">BAWASLU PROVINSI KALIMANTAN SELATAN</span>
                </div>

            </a>

            <button
                class="navbar-toggler border-0"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarNav"
                aria-controls="navbarNav"
                aria-expanded="false"
                aria-label="Toggle navigation">

                <span class="navbar-toggler-icon"></span>

            </button>

            <div class="collapse navbar-collapse" id="navbarNav">

                <ul class="navbar-nav ms-auto align-items-center gap-2 mt-3 mt-lg-0">

                    <li class="nav-item">

                        <a
                            class="nav-link {{ request()->routeIs('pegawai.dashboard') ? 'active' : '' }}"
                            href="{{ route('pegawai.dashboard') }}">

                            <i class="bi bi-grid-1x2-fill me-1"></i>
                            Dashboard

                        </a>

                    </li>

                    {{-- Menu Presensi dinonaktifkan sesuai kode sebelumnya
                    <li class="nav-item">
                        <a
                            class="nav-link {{ request()->routeIs('pegawai.absensi.*') ? 'active' : '' }}"
                            href="{{ route('pegawai.absensi.index') }}">

                            <i class="bi bi-camera-fill me-1"></i>
                            Presensi

                        </a>
                    </li>
                    --}}

                    <li class="nav-item">

                        <a
                            class="nav-link {{ request()->routeIs('pegawai.profile.*') ? 'active' : '' }}"
                            href="{{ route('pegawai.profile.index') }}">

                            <i class="bi bi-person-circle me-1"></i>
                            Profil

                        </a>

                    </li>

                    <li class="nav-item ms-lg-2">

                        <form method="POST" action="{{ route('pegawai.logout') }}">

                            @csrf

                            <button type="submit" class="btn btn-logout">

                                <i class="bi bi-box-arrow-right me-1"></i>
                                Logout

                            </button>

                        </form>

                    </li>

                </ul>

            </div>

        </div>

    </nav>

    <!-- Konten Utama -->
    <div class="container my-4">

        @yield('content')

    </div>

    <!-- Footer -->
    <footer class="footer-bawaslu text-center">

        <div class="container">

            <p class="mb-0">
                &copy; {{ date('Y') }}
                <strong>Badan Pengawas Pemilihan Umum</strong>.
                Sistem presensi Berbasis Wajah &amp; GPS.
            </p>

        </div>

    </footer>

    <!-- Notifikasi -->
    @include('components.app-notifications')

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    @stack('scripts')

    <!-- Branding SENSI -->
    @include('components.sensi-brand')

</body>
</html>