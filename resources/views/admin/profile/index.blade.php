@extends('layouts.admin')

@section('title', 'Profil Admin')

@section('content')
<style>
    /* Styling Khusus Halaman Profil */
    .card-header {
        background-color: #fff;
        border-bottom: 2px solid #f1f3f5;
        padding: 20px 25px;
    }

    .form-label {
        font-weight: 600;
        font-size: 14px;
        color: #333;
        margin-bottom: 6px;
    }
    
    .form-control {
        border: 1px solid #ced4da;
        border-radius: 6px;
        padding: 10px 12px;
        font-size: 14px;
        color: #333;
        transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
    }

    .form-control:focus {
        border-color: #8d1117;
        box-shadow: 0 0 0 0.2rem rgba(141, 17, 23, 0.15);
    }

    /* ==== MENYEMBUNYIKAN IKON MATA BAWAAN BROWSER ==== */
    input[type="password"]::-ms-reveal,
    input[type="password"]::-ms-clear {
        display: none;
    }

    /* Styling Input Group untuk ikon mata kustom */
    .input-group .form-control {
        border-right: none;
    }
    .input-group .input-group-text.eye-icon {
        background-color: #fff;
        border: 1px solid #ced4da;
        border-left: none;
        color: #6c757d;
        cursor: pointer;
        border-radius: 0 6px 6px 0;
    }
    .input-group .input-group-text.eye-icon:hover {
        color: #8d1117;
    }

    .profile-avatar-large {
        width: 120px;
        height: 120px;
        object-fit: cover;
        border-radius: 50%;
        border: 4px solid #fff;
        box-shadow: 0 0 15px rgba(0,0,0,0.1);
    }

    .profile-avatar-placeholder {
        width: 120px;
        height: 120px;
        background-color: #e9ecef;
        color: #6c757d;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        font-size: 40px;
        font-weight: bold;
        border: 4px solid #fff;
        box-shadow: 0 0 15px rgba(0,0,0,0.1);
    }

    .section-title {
        font-size: 15px;
        font-weight: 700;
        color: #1b2636;
        margin-top: 20px;
        margin-bottom: 15px;
        padding-bottom: 8px;
        border-bottom: 1px solid #e9ecef;
    }

    .btn-maroon {
        background-color: #8d1117;
        color: white;
        font-weight: 600;
        padding: 10px 24px;
        border-radius: 6px;
        border: none;
        transition: 0.2s;
    }
    .btn-maroon:hover {
        background-color: #6b0c11;
        color: white;
    }

    .btn-kembali {
        background-color: #f8f9fa;
        color: #495057;
        font-weight: 600;
        padding: 10px 24px;
        border-radius: 6px;
        border: 1px solid #ced4da;
    }
    .btn-kembali:hover {
        background-color: #e2e6ea;
        color: #333;
    }
</style>

<div class="row justify-content-center">
    <div class="col-md-10 col-lg-8">
        <div class="card border-0 shadow-sm" style="border-radius: 8px;">
            <div class="card-header">
                <h5 class="mb-0 fw-bold" style="color: #1b2636;">
                    <i class="bi bi-person-circle me-2"></i>Profil Administrator
                </h5>
            </div>
            
            <div class="card-body p-4">
                @if(session('success'))
                    <div class="alert alert-success border-0 border-start border-4 border-success mb-4">
                        <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                    </div>
                @endif

                <form action="{{ route('admin.profile.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <!-- Foto Profil -->
                    <div class="text-center mb-4 pb-3 border-bottom">
                        @if(auth()->user()->foto_profil)
                            <img src="{{ asset('storage/' . auth()->user()->foto_profil) }}" 
                                 class="profile-avatar-large mb-3" 
                                 alt="Foto Profil">
                        @else
                            <div class="profile-avatar-placeholder mb-3">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </div>
                        @endif
                        <div class="mt-2">
                            <label for="foto_profil" class="btn btn-sm btn-outline-secondary px-3">
                                <i class="bi bi-camera me-1"></i> Ganti Foto Profil
                            </label>
                            <input type="file" name="foto_profil" id="foto_profil" class="d-none @error('foto_profil') is-invalid @enderror" accept="image/*">
                            <div class="text-muted mt-2" style="font-size: 12px;">Format: JPG, PNG. Maksimal 2MB.</div>
                            @error('foto_profil')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <!-- Informasi Akun -->
                    <div class="section-title">
                        <i class="bi bi-person-lines-fill me-2"></i> Informasi Akun
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" 
                                   value="{{ old('name', auth()->user()->name) }}" required>
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" 
                                   value="{{ old('email', auth()->user()->email) }}" required>
                            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <!-- Keamanan -->
                    <div class="section-title">
                        <i class="bi bi-shield-lock me-2"></i> Ganti Password
                    </div>

                    <div class="row mb-4">
                        <!-- Password Baru -->
                        <div class="col-md-6">
                            <label class="form-label">Password Baru</label>
                            <div class="input-group">
                                <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror" 
                                       placeholder="Kosongkan jika tidak diubah">
                                <span class="input-group-text eye-icon" onclick="togglePassword('password', 'toggleIcon1')">
                                    <i class="bi bi-eye" id="toggleIcon1"></i>
                                </span>
                            </div>
                            @error('password')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                        </div>

                        <!-- Konfirmasi Password -->
                        <div class="col-md-6">
                            <label class="form-label">Konfirmasi Password Baru</label>
                            <div class="input-group">
                                <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" 
                                       placeholder="Ulangi password baru">
                                <span class="input-group-text eye-icon" onclick="togglePassword('password_confirmation', 'toggleIcon2')">
                                    <i class="bi bi-eye" id="toggleIcon2"></i>
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Tombol Aksi -->
                    <div class="d-flex justify-content-end gap-2 border-top pt-4">
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-kembali">
                            Batal
                        </a>
                        <button type="submit" class="btn btn-maroon">
                            <i class="bi bi-save me-1"></i> Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    // Script untuk menampilkan nama file saat dipilih
    document.getElementById('foto_profil').addEventListener('change', function(e) {
        var fileName = e.target.files[0].name;
        alert('File dipilih: ' + fileName);
    });

    // Script untuk Toggle Password (Ikon Mata)
    function togglePassword(inputId, iconId) {
        var input = document.getElementById(inputId);
        var icon = document.getElementById(iconId);
        
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('bi-eye');
            icon.classList.add('bi-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.remove('bi-eye-slash');
            icon.classList.add('bi-eye');
        }
    }
</script>
@endsection