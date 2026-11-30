@extends('layouts.admin')

@section('title', 'Edit Pegawai')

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
                    <i class="bi bi-pencil-square me-2"></i>Edit Data Pegawai
                </h5>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('admin.pegawai.update', $pegawai->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="row mb-3">
                        <!-- NIP -->
                        <div class="col-md-6">
                            <label class="form-label">NIP (Nomor Induk Pegawai)</label>
                            <input type="text" name="nip" class="form-control @error('nip') is-invalid @enderror" value="{{ old('nip', $pegawai->nip) }}" required>
                            @error('nip')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        
                        <!-- Nama -->
                        <div class="col-md-6">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $pegawai->name) }}" required>
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <!-- Email -->
                        <div class="col-md-6">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $pegawai->email) }}" required>
                            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        
                        <!-- Role -->
                        <div class="col-md-6">
                            <label class="form-label">Role / Hak Akses</label>
                            <select name="role" class="form-select @error('role') is-invalid @enderror" required>
                                <option value="pegawai" {{ old('role', $pegawai->role) == 'pegawai' ? 'selected' : '' }}>Pegawai</option>
                                <option value="admin" {{ old('role', $pegawai->role) == 'admin' ? 'selected' : '' }}>Admin</option>
                            </select>
                            @error('role')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="row mb-4">
                        <!-- Password -->
                        <div class="col-md-6">
                            <label class="form-label">Password Baru (Opsional)</label>
                            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="Kosongkan jika tidak diubah">
                            <small class="text-muted" style="font-size: 12px;">Minimal 8 karakter.</small>
                            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <!-- Foto Profil -->
                        <div class="col-md-6">
                            <label class="form-label">Foto Profil</label>
                            @if($pegawai->foto_profil)
                                <div class="d-flex align-items-center gap-2 mb-2">
                                    <img src="{{ asset('storage/' . $pegawai->foto_profil) }}" alt="Foto Profil" class="border rounded" style="width: 45px; height: 45px; object-fit: cover;">
                                    <span class="text-muted" style="font-size: 12px;">Foto saat ini</span>
                                </div>
                            @endif
                            <input type="file" name="foto_profil" class="form-control @error('foto_profil') is-invalid @enderror" accept="image/*">
                            <small class="text-muted" style="font-size: 12px;">Pilih file untuk mengganti foto.</small>
                            @error('foto_profil')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <!-- Status Aktif -->
                    <div class="row mb-4">
                        <div class="col-md-12">
                            <div class="form-check form-switch">
                                <input type="hidden" name="is_active" value="0">
                                <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $pegawai->is_active) ? 'checked' : '' }}>
                                <label class="form-check-label fw-semibold text-dark" for="is_active" style="font-size: 14px; margin-top: 2px;">
                                    Akun Aktif (Pegawai dapat login dan absen)
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- Tombol Aksi -->
                    <div class="d-flex justify-content-end gap-2 border-top pt-4">
                        <a href="{{ route('admin.pegawai.index') }}" class="btn btn-kembali">
                            Batal
                        </a>
                        <button type="submit" class="btn btn-simpan">
                            <i class="bi bi-save me-1"></i> Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection