@extends('layouts.admin')

@section('title', 'Tambah Pegawai')

@section('content')
<style>
    /* Styling Khusus Form agar Rapi & Profesional */
    .form-label {
        font-weight: 600;
        font-size: 14px;
        color: #333;
        margin-bottom: 6px;
    }
    
    .form-control, .form-select {
        border: 1px solid #ced4da;
        border-radius: 6px;
        padding: 10px 12px;
        font-size: 14px;
        color: #333;
        transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
    }

    .form-control:focus, .form-select:focus {
        border-color: #8d1117;
        box-shadow: 0 0 0 0.2rem rgba(141, 17, 23, 0.15);
    }

    .btn-simpan {
        background-color: #8d1117; /* Maroon Bawaslu */
        color: white;
        font-weight: 600;
        padding: 10px 24px;
        border-radius: 6px;
        border: none;
    }

    .btn-simpan:hover {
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

    .card-header {
        background-color: #fff;
        border-bottom: 2px solid #f1f3f5;
        padding: 20px 25px;
    }
</style>

<div class="row justify-content-center">
    <div class="col-md-10 col-lg-8">
        <div class="card border-0 shadow-sm" style="border-radius: 8px;">
            <div class="card-header">
                <h5 class="mb-0 fw-bold" style="color: #1b2636;">
                    <i class="bi bi-person-plus-fill me-2"></i>Formulir Tambah Pegawai
                </h5>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('admin.pegawai.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="row mb-3">
                        <!-- NIP -->
                        <div class="col-md-6">
                            <label class="form-label">NIP (Nomor Induk Pegawai)</label>
                            <input type="text" name="nip" class="form-control @error('nip') is-invalid @enderror" value="{{ old('nip') }}" placeholder="Masukkan NIP" required>
                            @error('nip')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        
                        <!-- Nama -->
                        <div class="col-md-6">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" placeholder="Masukkan Nama Lengkap" required>
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <!-- Email -->
                        <div class="col-md-6">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" placeholder="contoh: nama@bawaslu.go.id" required>
                            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        
                        <!-- Password -->
                        <div class="col-md-6">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="Minimal 8 karakter" required>
                            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="row mb-4">
                        <!-- Role -->
                        <div class="col-md-6">
                            <label class="form-label">Role / Hak Akses</label>
                            <select name="role" class="form-select @error('role') is-invalid @enderror" required>
                                <option value="pegawai" {{ old('role') == 'pegawai' ? 'selected' : '' }}>Pegawai</option>
                                <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                            </select>
                            @error('role')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <!-- Foto Profil -->
                        <div class="col-md-6">
                            <label class="form-label">Foto Profil (Opsional)</label>
                            <input type="file" name="foto_profil" class="form-control @error('foto_profil') is-invalid @enderror" accept="image/*">
                            <small class="text-muted" style="font-size: 12px;">Format: JPG, PNG. Maks 2MB.</small>
                            @error('foto_profil')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <!-- Tombol Aksi -->
                    <div class="d-flex justify-content-end gap-2 border-top pt-4">
                        <a href="{{ route('admin.pegawai.index') }}" class="btn btn-kembali">
                            Batal
                        </a>
                        <button type="submit" class="btn btn-simpan">
                            <i class="bi bi-save me-1"></i> Simpan Data
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection