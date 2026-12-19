<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk Pegawai - Sistem Presensi</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="{{ asset('css/sensi-login.css') }}">
</head>
<body>
<main class="login-shell">
    <section class="brand-panel" aria-label="Identitas Instansi">
        <h2 class="brand-title">Sistem Presensi<br>Bawaslu Prov Kalsel</h2>
        <div class="logo-stage">
            <div class="logo-tile">
                <img src="{{ asset('images/logo-bawaslu.png') }}" alt="Logo Bawaslu" width="240" height="240" fetchpriority="high">
            </div>
        </div>
    </section>

    <section class="form-panel" aria-label="Formulir Login Pegawai">
        <div class="login-wrap">
            <div class="login-card">
                <h1>Selamat Datang</h1>
                <p class="lead-text">Silakan masuk menggunakan NIP untuk melanjutkan</p>
                <hr>

                <form method="POST" action="{{ route('pegawai.login.post') }}" autocomplete="on">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label" for="nip">NIP (Nomor Induk Pegawai)</label>
                        <div class="input-group">
                            <span class="input-group-text" aria-hidden="true"><i class="bi bi-person"></i></span>
                            <input
                                type="text"
                                name="nip"
                                id="nip"
                                class="form-control @error('nip') is-invalid @enderror"
                                placeholder="Masukkan NIP"
                                value="{{ old('nip') }}"
                                required
                                autofocus
                                autocomplete="username"
                            >
                        </div>
                        @error('nip')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="password">Password</label>
                        <div class="input-group">
                            <span class="input-group-text" aria-hidden="true"><i class="bi bi-lock"></i></span>
                            <input
                                type="password"
                                name="password"
                                id="password"
                                class="form-control @error('password') is-invalid @enderror"
                                placeholder="Masukkan password"
                                required
                                autocomplete="current-password"
                            >
                            <button
                                type="button"
                                class="btn-toggle"
                                onclick="togglePassword()"
                                aria-label="Tampilkan atau sembunyikan password"
                            >
                                <i class="bi bi-eye" id="toggleIcon" aria-hidden="true"></i>
                            </button>
                        </div>
                        @error('password')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-check mb-4">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                        <label class="form-check-label text-muted" for="remember">Ingat saya</label>
                    </div>

                    <button type="submit" class="btn btn-masuk w-100">Masuk</button>

                    <a href="{{ url('/') }}" class="btn-back-dashboard">
                        <span aria-hidden="true">&larr;</span>
                        Kembali ke Halaman Utama
                    </a>

                    <div class="divider-atau">atau</div>

                    <a href="{{ url('/login') }}" class="btn btn-outline-secondary btn-admin w-100">
                        <i class="bi bi-shield-lock me-1" aria-hidden="true"></i> Masuk sebagai Admin
                    </a>
                </form>
            </div>
        </div>
    </section>
</main>

<script>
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

document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.login-shell form').forEach(function (form) {
        const button = form.querySelector('button[type="submit"]');
        if (!button) return;
        const originalContent = button.innerHTML;

        function restoreButton() {
            button.disabled = false;
            button.innerHTML = originalContent;
            button.removeAttribute('aria-busy');
            form.dataset.loading = 'false';
        }

        form.addEventListener('submit', function (event) {
            if (form.dataset.loading === 'true') {
                event.preventDefault();
                return;
            }
            form.dataset.loading = 'true';
            button.disabled = true;
            button.setAttribute('aria-busy', 'true');
            button.innerHTML = '<span class="sensi-spinner" aria-hidden="true"></span>Memproses...';
        });

        window.addEventListener('pageshow', restoreButton);
    });
});
</script>

@include('components.sensi-brand')
</body>
</html>
