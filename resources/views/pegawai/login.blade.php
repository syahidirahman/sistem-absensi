
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk Pegawai - Sistem Presensi</title>

    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    <style>
        :root {
            --navy: #921318;
            --blue: #e62129;
            --paper: #ffffff;
            --ink: #273142;
            --muted: #697386;
            --line: #dce1e8;
        }

        * {
            box-sizing: border-box;
        }

        html, body {
            width: 100%;
            min-height: 100%;
            margin: 0;
            padding: 0;
        }

        body {
            min-height: 100vh;
            font-family: 'Inter', system-ui, -apple-system, 'Segoe UI', sans-serif;
            color: var(--ink);
            background: #fff;
        }

        /* LAYOUT UTAMA */
        .login-shell {
            width: 100%;
            min-height: 100vh;
            height: 100vh;
            display: grid;
            grid-template-columns: 1fr 1fr;
            overflow: hidden;
            background: #fff;
        }

        /* PANEL KIRI */
        .brand-panel {
            position: relative;
            isolation: isolate;
            min-width: 0;
            min-height: 100vh;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            padding: 5.2vh 5vw;
            color: #fff;
            background: #921318;
        }

        /* Pola geometris */
        .brand-panel::before {
            content: '';
            position: absolute;
            z-index: -1;
            inset: 0;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='52' height='90' viewBox='0 0 52 90'%3E%3Cpath d='M26 0V15L52 30V60L26 75V90M26 15L0 30V60L26 75' fill='none' stroke='%23ffffff' stroke-opacity='.18'/%3E%3C/svg%3E");
            background-size: 78px 135px;
            -webkit-mask-image: radial-gradient(circle at 12% 10%, #000 0%, transparent 62%);
            mask-image: radial-gradient(circle at 12% 10%, #000 0%, transparent 62%);
            pointer-events: none;
        }

        .brand-panel > * {
            position: relative;
            z-index: 1;
        }

        /* Judul Bawaslu */
        .brand-title {
            margin: 0;
            color: #fff;
            font-size: clamp(1.5rem, 2.2vw, 2rem);
            font-weight: 700;
            line-height: 1.12;
            letter-spacing: -.035em;
        }

        .brand-title::after {
            content: '';
            display: block;
            width: 42px;
            height: 3px;
            margin-top: .75rem;
            border-radius: 2px;
            background: #e62129;
        }

        /* Logo */
        .logo-stage {
            flex: 1;
            min-height: 0;
            display: grid;
            place-items: center;
        }

        .logo-tile {
            width: min(40%, 310px);
            min-width: 190px;
            aspect-ratio: 1;
            display: grid;
            place-items: center;
            padding: 1.8rem;
            border-radius: 20px;
            background: #fff;
            box-shadow: 0 10px 30px rgba(0, 0, 0, .15);
        }

        .logo-tile img {
            display: block;
            width: 100%;
            height: 100%;
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
        }

        /* PANEL KANAN */
        .form-panel {
            min-width: 0;
            min-height: 100vh;
            display: grid;
            place-items: center;
            padding: 5vh 4vw;
            background: #fff;
        }

        .login-wrap {
            width: 100%;
            max-width: 520px;
        }

        /* Sembunyikan link kembali */
        .back-link {
            display: none;
        }

        /* CARD LOGIN */
        .login-card {
            width: 100%;
            max-width: 520px;
            padding: clamp(2rem, 3vw, 3rem);
            border: 1px solid #e1e4e9;
            border-radius: 12px;
            background: #fff;
            box-shadow: 0 8px 25px rgba(20, 30, 45, .045);
        }

        .login-card h1 {
            margin: 0 0 .45rem;
            color: #273142;
            font-size: clamp(1.35rem, 1.7vw, 1.65rem);
            font-weight: 700;
            line-height: 1.3;
            text-align: center;
        }

        .login-card .lead-text {
            margin: 0 0 1.65rem;
            color: #697386;
            font-size: .78rem;
            line-height: 1.5;
            text-align: center;
        }

        .login-card hr {
            margin: 0 0 1.5rem;
            border-color: var(--line);
            opacity: .5;
        }

        /* LABEL */
        .form-label {
            display: block;
            margin-bottom: .45rem;
            color: #273142;
            font-size: .76rem;
            font-weight: 700;
        }

        /* INPUT */
        .input-group {
            flex-wrap: nowrap;
            border-radius: 7px;
            transition: box-shadow .15s ease;
        }

        .input-group:focus-within {
            box-shadow: 0 0 0 .2rem rgba(230, 33, 41, .10);
        }

        .input-group .input-group-text,
        .input-group .form-control,
        .input-group .btn-toggle {
            min-height: 43px;
            padding: .65rem .75rem;
            border-color: var(--line);
            font-size: .78rem;
        }

        .input-group .input-group-text {
            color: #7b8493;
            background: #fff;
        }

        .input-group .form-control {
            min-width: 0;
            color: #273142;
            background: #fff;
        }

        .input-group .form-control::placeholder {
            color: #9aa3b2;
            opacity: 1;
        }

        /* Border merah input NIP */
        .login-card form > .mb-3:first-of-type .input-group .input-group-text,
        .login-card form > .mb-3:first-of-type .input-group .form-control {
            border-color: #ff777d;
        }

        .input-group .form-control:focus {
            border-color: #e62129;
            box-shadow: none;
        }

        /* TOMBOL LIHAT PASSWORD */
        .btn-toggle {
            display: flex;
            align-items: center;
            justify-content: center;
            min-width: 43px;
            color: #8993a3;
            background: #fff;
            border: 1px solid var(--line);
            border-left: 0;
            cursor: pointer;
        }

        .btn-toggle:hover,
        .btn-toggle:focus-visible {
            color: #273142;
            background: #f8f9fb;
        }

        /* INGAT SAYA */
        .form-check {
            min-height: auto;
            margin-bottom: 1.25rem !important;
            padding-left: 1.5rem;
        }

        .form-check-input {
            width: .9rem;
            height: .9rem;
            margin-top: .15rem;
            margin-left: -1.5rem;
            border-color: #cbd2dc;
        }

        .form-check-input:checked {
            border-color: #e62129;
            background-color: #e62129;
        }

        .form-check-label {
            color: #778091 !important;
            font-size: .72rem !important;
            line-height: 1.4;
        }

        /* TOMBOL MASUK */
        .btn-masuk {
            --bs-btn-bg: #e62129;
            --bs-btn-border-color: #e62129;
            --bs-btn-hover-bg: #c91b22;
            --bs-btn-hover-border-color: #c91b22;
            --bs-btn-active-bg: #ad171d;
            --bs-btn-active-border-color: #ad171d;
            --bs-btn-disabled-bg: #e62129;
            --bs-btn-disabled-border-color: #e62129;
            --bs-btn-focus-shadow-rgb: 230, 33, 41;

            min-height: 43px;
            padding: .7rem 1rem;
            border-radius: 7px;
            color: #fff;
            font-size: .78rem;
            font-weight: 600;
        }

        /* PEMISAH */
        .divider-atau {
            display: flex;
            align-items: center;
            gap: .75rem;
            margin: 1.1rem 0;
            color: #9aa2af;
            font-size: .72rem;
        }

        .divider-atau::before,
        .divider-atau::after {
            content: '';
            flex: 1;
            height: 1px;
            background: #e5e8ed;
        }

        /* TOMBOL ADMIN */
        .btn-admin {
            min-height: 43px;
            padding: .65rem 1rem;
            border-color: var(--line);
            border-radius: 7px;
            color: #273142;
            font-size: .76rem;
            font-weight: 500;
        }

        .btn-admin:hover {
            border-color: #c5ccd7;
            color: #202938;
            background: #f7f8fa;
        }

        .text-danger.small {
            font-size: .75rem;
        }

        /* RESPONSIVE TABLET DAN HP */
        @media (max-width: 767.98px) {

            .login-shell {
                min-height: 100vh;
                height: auto;
                grid-template-columns: 1fr;
                grid-template-rows: auto 1fr;
            }

            .brand-panel {
                min-height: 24vh;
                flex-direction: row;
                align-items: center;
                gap: 1.25rem;
                padding: 1.25rem 1.5rem;
            }

            .brand-title {
                font-size: 1.35rem;
            }

            .brand-title::after {
                width: 36px;
                margin-top: .55rem;
            }

            .logo-stage {
                flex: 0 0 auto;
                order: -1;
            }

            .logo-tile {
                width: 88px;
                min-width: 88px;
                padding: .65rem;
                border-radius: 12px;
            }

            .form-panel {
                min-height: 76vh;
                padding: 2.5rem 1.25rem;
            }

            .login-wrap,
            .login-card {
                max-width: 440px;
            }

            .login-card {
                padding: 2rem 1.5rem;
            }
        }

        @media (max-width: 380px) {

            .brand-panel {
                padding: 1rem;
                gap: .9rem;
            }

            .brand-title {
                font-size: 1.1rem;
            }

            .logo-tile {
                width: 72px;
                min-width: 72px;
            }

            .login-card {
                padding: 1.5rem 1.1rem;
            }
        }


/* =========================================
   SENSI — PREMIUM SEAMLESS LOGIN
   Final CSS
   ========================================= */

:root {
    --sensi-maroon: #921318;
    --sensi-red: #c5222b;
    --sensi-ink: #252936;
    --sensi-muted: #747b89;
    --sensi-border: #e5e7eb;
}

/* Mencegah halaman utama memiliki scroll */
html,
body {
    width: 100%;
    height: 100%;
    min-height: 0;
    margin: 0;
    overflow: hidden;
}

body {
    background: #f2f3f5;
}

/* Layout utama */
.login-shell {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 0 !important;

    width: 100%;
    height: 100vh;
    height: 100dvh;
    min-height: 0;

    padding: 12px !important;
    box-sizing: border-box;
    overflow: hidden;

    border-radius: 22px;
    background: #f2f3f5;
}

/* Panel branding */
.brand-panel {
    position: relative;
    isolation: isolate;

    height: 100%;
    min-height: 0;
    box-sizing: border-box;
    overflow: hidden;

    padding: clamp(28px, 4vw, 58px);

    border-radius: 15px 0 0 15px !important;

    background:
        radial-gradient(
            circle at 15% 15%,
            rgba(255,255,255,.12),
            transparent 38%
        ),
        linear-gradient(
            145deg,
            #a51c23 0%,
            #921318 50%,
            #690e14 100%
        );

    color: #fff;
}

/* Ornamen dekoratif */
.brand-panel::after {
    content: "";
    position: absolute;
    z-index: -1;

    width: 350px;
    height: 350px;

    right: -160px;
    bottom: -170px;

    border: 1px solid rgba(255,255,255,.13);
    border-radius: 50%;

    box-shadow:
        0 0 0 35px rgba(255,255,255,.025),
        0 0 0 75px rgba(255,255,255,.018);

    pointer-events: none;
}

/* Panel form */
.form-panel {
    display: flex;
    align-items: center;
    justify-content: center;

    height: 100%;
    min-height: 0;
    box-sizing: border-box;
    overflow: hidden;

    padding: clamp(24px, 4vw, 58px);

    border-radius: 0 15px 15px 0 !important;

    background: #fff;
}

/* Kontainer form */
.login-card {
    width: 100%;
    max-width: 410px;
    margin: auto;

    padding: 0;

    border: 0 !important;
    border-radius: 0 !important;
    background: transparent !important;
    box-shadow: none !important;
}

/* Judul */
.login-card h1,
.login-card h2 {
    color: var(--sensi-ink);
    font-weight: 750;
    letter-spacing: -.6px;
}

/* Deskripsi */
.login-card p {
    color: var(--sensi-muted);
}

/* Label */
.login-card .form-label {
    margin-bottom: 8px;
    color: #343946;
    font-size: 13px;
    font-weight: 650;
}

/* Jarak antar input */
.login-card .mb-3 {
    margin-bottom: 17px !important;
}

/* Input */
.login-card .form-control {
    min-height: 47px;
    padding: 11px 14px;

    border: 1px solid var(--sensi-border) !important;
    border-radius: 10px !important;

    background: #fafbfc !important;
    color: var(--sensi-ink);

    font-size: 14px;

    box-shadow: none !important;

    transition:
        border-color .2s ease,
        background .2s ease,
        box-shadow .2s ease;
}

.login-card .form-control:focus {
    border-color: var(--sensi-maroon) !important;
    background: #fff !important;

    box-shadow:
        0 0 0 3px rgba(146,19,24,.08) !important;
}

/* Input password dan tombol mata */
.login-card .input-group .form-control {
    border-radius: 10px 0 0 10px !important;
}

.login-card .input-group .btn-toggle {
    border: 1px solid var(--sensi-border) !important;
    border-left: 0 !important;
    border-radius: 0 10px 10px 0 !important;

    background: #fafbfc !important;
    color: var(--sensi-muted);
}

/* Tombol login */
.login-card .btn-login {
    width: 100%;
    min-height: 48px;

    margin-top: 5px;

    border: 0 !important;
    border-radius: 10px !important;

    background: linear-gradient(
        135deg,
        #a51c23,
        #811018
    ) !important;

    color: #fff !important;
    font-weight: 650;

    box-shadow: 0 6px 16px rgba(146,19,24,.16);

    transition:
        transform .2s ease,
        box-shadow .2s ease;
}

.login-card .btn-login:hover {
    transform: translateY(-2px);
    box-shadow: 0 9px 20px rgba(146,19,24,.23);
}

/* Logo */
.logo-tile {
    border-radius: 15px !important;
    transition: transform .2s ease;
}

.logo-tile:hover {
    transform: translateY(-2px);
}

/* Animasi masuk */
@keyframes sensiBrandEnter {
    from {
        opacity: 0;
        transform: translateX(-8px);
    }

    to {
        opacity: 1;
        transform: translateX(0);
    }
}

@keyframes sensiFormEnter {
    from {
        opacity: 0;
        transform: translateY(8px);
    }

    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.brand-panel {
    animation: sensiBrandEnter .4s ease both;
}

.login-card {
    animation: sensiFormEnter .45s ease .05s both;
}

/* =========================================
   RESPONSIVE — TABLET & HP
   ========================================= */

@media (max-width: 768px) {
    .login-shell {
        grid-template-columns: 1fr;
        grid-template-rows: 30% 70%;

        height: 100vh;
        height: 100dvh;

        padding: 9px !important;
        border-radius: 17px;
    }

    .brand-panel {
        height: 100%;
        min-height: 0;

        padding: 18px 22px;

        border-radius: 12px 12px 0 0 !important;
    }

    .form-panel {
        height: 100%;
        min-height: 0;

        padding: 15px 22px;

        border-radius: 0 0 12px 12px !important;
    }

    .login-card {
        max-width: 430px;
    }

    .login-card .mb-3 {
        margin-bottom: 12px !important;
    }

    .login-card .form-label {
        margin-bottom: 6px;
    }

    .login-card .form-control {
        min-height: 43px;
    }

    .login-card .btn-login {
        min-height: 44px;
    }
}

/* HP dengan layar pendek */
@media (max-width: 768px) and (max-height: 700px) {
    .login-shell {
        grid-template-rows: 25% 75%;
        padding: 7px !important;
    }

    .brand-panel {
        padding: 12px 18px;
    }

    .form-panel {
        padding: 10px 18px;
    }

    .login-card .mb-3 {
        margin-bottom: 9px !important;
    }

    .login-card .form-control {
        min-height: 40px;
    }

    .login-card .btn-login {
        min-height: 41px;
    }
}

/* Aksesibilitas */
@media (prefers-reduced-motion: reduce) {
    .brand-panel,
    .login-card {
        animation: none !important;
    }

    *,
    *::before,
    *::after {
        transition: none !important;
    }
}


/* =========================================
   SENSI LOGIN LOADING
   ========================================= */

.btn-masuk:disabled {
    opacity: .85;
    cursor: not-allowed;
    transform: none;
    box-shadow: none;
}

/* Spinner loading */
.sensi-spinner {
    display: inline-block;
    width: 16px;
    height: 16px;
    margin-right: 9px;
    vertical-align: -3px;

    border: 2px solid rgba(255, 255, 255, .35);
    border-top-color: #fff;
    border-radius: 50%;

    animation: sensiSpin .7s linear infinite;
}

@keyframes sensiSpin {
    to {
        transform: rotate(360deg);
    }
}

/* Transisi tombol */
.btn-masuk {
    transition:
        opacity .2s ease,
        box-shadow .2s ease,
        background-color .2s ease;
}

/* Tombol kembali ke dashboard */
.btn-back-dashboard {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;

    width: 100%;
    margin-top: 14px;
    padding: 11px 16px;

    color: #555;
    background: transparent;

    border: 1px solid #e2e2e2;
    border-radius: 10px;

    font-size: 13px;
    font-weight: 600;
    text-decoration: none;

    transition: all .25s ease;
}

.btn-back-dashboard:hover {
    color: #a80000;
    background: #fff8f8;
    border-color: #c90000;
    transform: translateY(-2px);
}
    </style>
</head>

<body>

<div class="login-shell">

    <!-- Panel Kiri (Identitas) -->
    <div class="brand-panel">

        <h1 class="brand-title">
            Sistem Presensi<br>Bawaslu Prov Kalsel
        </h1>

        <div class="logo-stage">
            <div class="logo-tile">
                <!-- Pastikan gambar logo ada di public/images/logo-bawaslu.png -->
                <img src="{{ asset('images/logo-bawaslu.png') }}" alt="Logo Bawaslu">
            </div>
        </div>

    </div>

    <!-- Panel Kanan (Form Login Pegawai) -->
    <div class="form-panel">

        <div class="login-wrap">

            <a href="{{ url('/') }}" class="back-link">
                <i class="bi bi-arrow-left"></i> Kembali ke halaman utama
            </a>

            <div class="login-card">

                <h1>Selamat Datang</h1>

                <p class="lead-text">
                    Silahkan masuk menggunakan NIP untuk melanjutkan
                </p>

                <hr>

                <!-- Form Login Pegawai -->
                <form method="POST"
                      action="{{ route('pegawai.login.post') }}"
                      autocomplete="on">

                    @csrf

                    <!-- Input NIP (Bukan Email) -->
                    <div class="mb-3">

                        <label class="form-label">
                            NIP (Nomor Induk Pegawai)
                        </label>

                        <div class="input-group">

                            <span class="input-group-text">
                                <i class="bi bi-person"></i>
                            </span>

                            <input
                                type="text"
                                name="nip"
                                class="form-control @error('nip') is-invalid @enderror"
                                placeholder="Masukkan NIP"
                                value="{{ old('nip') }}"
                                required
                                autofocus
                                autocomplete="username"
                            >

                        </div>

                        @error('nip')
                            <div class="text-danger small mt-1">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                    <!-- Input Password -->
                    <div class="mb-3">

                        <label class="form-label">
                            Password
                        </label>

                        <div class="input-group">

                            <span class="input-group-text">
                                <i class="bi bi-lock"></i>
                            </span>

                            <input
                                type="password"
                                name="password"
                                id="password"
                                class="form-control @error('password') is-invalid @enderror"
                                placeholder="Masukkan password"
                                required
                                autocomplete="current-password"
                            >

                            <span
                                class="btn-toggle"
                                style="cursor:pointer;"
                                onclick="togglePassword()"
                            >
                                <i class="bi bi-eye" id="toggleIcon"></i>
                            </span>

                        </div>

                        @error('password')
                            <div class="text-danger small mt-1">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                    <!-- INGAT SAYA (Remember Me) -->
                    <div class="form-check mb-4">

                        <input
                            class="form-check-input"
                            type="checkbox"
                            name="remember"
                            id="remember"
                            {{ old('remember') ? 'checked' : '' }}
                        >

                        <label
                            class="form-check-label text-muted"
                            for="remember"
                            style="font-size: 0.9rem;"
                        >
                            Ingat saya
                        </label>

                    </div>

                    <!-- Tombol Masuk -->
                    <button type="submit" class="btn btn-masuk w-100">
                        Masuk
                    </button>

                    <a href="{{ url('/') }}" class="btn-back-dashboard">
    <span>←</span>
    Kembali ke Halaman Utama
</a>

                    <div class="divider-atau">
                        atau
                    </div>

                    <!-- Tombol ke Login Admin -->
                    <a
                        href="{{ url('/login') }}"
                        class="btn btn-outline-secondary btn-admin w-100"
                    >
                        <i class="bi bi-shield-lock me-1"></i>
                        Masuk sebagai Admin
                    </a>

                </form>

            </div>

        </div>

    </div>

</div>

<script>
    
/* =========================================
   SENSI LOGIN JAVASCRIPT
   Password Toggle + Submit Loading
   ========================================= */

// Tampilkan / sembunyikan password
function togglePassword() {
    const passwordInput = document.getElementById('password');
    const toggleIcon = document.getElementById('toggleIcon');

    if (!passwordInput || !toggleIcon) return;

    if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        toggleIcon.classList.replace('bi-eye', 'bi-eye-slash');
    } else {
        passwordInput.type = 'password';
        toggleIcon.classList.replace('bi-eye-slash', 'bi-eye');
    }
}

// Efek loading ketika form login dikirim
document.addEventListener('DOMContentLoaded', function () {

    const loginForms = document.querySelectorAll(
        '.login-shell form'
    );

    loginForms.forEach(function (form) {

        const button = form.querySelector(
            'button[type="submit"]'
        );

        if (!button) return;

        const originalContent = button.innerHTML;

        // Pulihkan tombol
        function restoreButton() {
            button.disabled = false;
            button.innerHTML = originalContent;
            button.removeAttribute('aria-busy');
            form.dataset.loading = 'false';
        }

        // Jalankan ketika form dikirim
        form.addEventListener('submit', function (event) {

            // Mencegah pengiriman berulang
            if (form.dataset.loading === 'true') {
                event.preventDefault();
                return;
            }

            form.dataset.loading = 'true';

            button.disabled = true;
            button.setAttribute('aria-busy', 'true');

            button.innerHTML = `
                <span class="sensi-spinner"></span>
                Memproses...
            `;
        });

        // Pulihkan ketika pengguna kembali ke halaman
        window.addEventListener('pageshow', function () {
            restoreButton();
        });

    });

});

</script>

@include('components.sensi-brand')
</body>
</html>
