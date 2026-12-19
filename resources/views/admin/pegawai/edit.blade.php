@extends('layouts.admin')

@section('title', 'Edit Pegawai')

@section('content')

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.2/cropper.min.css">

<style>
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
        background-color: #8d1117;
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

    #cropModal {
        z-index: 1055;
    }

    .modal-backdrop {
        z-index: 1050;
    }

    #cropModal .modal-body {
        min-height: 300px;
        overflow: hidden;
    }

    #cropImage {
        display: block;
        max-width: 100%;
        max-height: 65vh;
    }

    #photoPreview {
        width: 100px;
        height: 100px;
        object-fit: cover;
        border-radius: 50%;
        border: 3px solid #ddd;
    }
</style>

<div class="row justify-content-center">
    <div class="col-md-10 col-lg-8">
        <div class="card border-0 shadow-sm" style="border-radius: 8px;">

            <div class="card-header">
                <h5 class="mb-0 fw-bold" style="color: #1b2636;">
                    <i class="bi bi-pencil-square me-2"></i>
                    Edit Data Pegawai
                </h5>
            </div>

            <div class="card-body p-4">

                <form
                    id="pegawaiForm"
                    action="{{ route('admin.pegawai.update', $pegawai->id) }}"
                    method="POST"
                    enctype="multipart/form-data"
                >
                    @csrf
                    @method('PUT')

                    <div class="row mb-3">

                        <div class="col-md-6">
                            <label class="form-label">NIP (Nomor Induk Pegawai)</label>

                            <input
                                type="text"
                                name="nip"
                                class="form-control @error('nip') is-invalid @enderror"
                                value="{{ old('nip', $pegawai->nip) }}"
                                required
                            >

                            @error('nip')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Nama Lengkap</label>

                            <input
                                type="text"
                                name="name"
                                class="form-control @error('name') is-invalid @enderror"
                                value="{{ old('name', $pegawai->name) }}"
                                required
                            >

                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>

                    <div class="row mb-3">

                        <div class="col-md-6">
                            <label class="form-label">Email</label>

                            <input
                                type="email"
                                name="email"
                                class="form-control @error('email') is-invalid @enderror"
                                value="{{ old('email', $pegawai->email) }}"
                                required
                            >

                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Role / Hak Akses</label>

                            <select
                                name="role"
                                class="form-select @error('role') is-invalid @enderror"
                                required
                            >
                                <option value="pegawai" {{ old('role', $pegawai->role) == 'pegawai' ? 'selected' : '' }}>
                                    Pegawai
                                </option>

                                <option value="admin" {{ old('role', $pegawai->role) == 'admin' ? 'selected' : '' }}>
                                    Admin
                                </option>
                            </select>

                            @error('role')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>

                    <div class="row mb-4">

                        <div class="col-md-6">
                            <label class="form-label">Password Baru (Opsional)</label>

                            <input
                                type="password"
                                name="password"
                                class="form-control @error('password') is-invalid @enderror"
                                placeholder="Kosongkan jika tidak diubah"
                                autocomplete="new-password"
                            >

                            <small class="text-muted" style="font-size: 12px;">
                                Minimal 8 karakter.
                            </small>

                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Foto Profil</label>

                            <div class="mb-2" id="previewContainer">

                                @if($pegawai->foto_profil)
                                    <img
                                        id="photoPreview"
                                        src="{{ asset('storage/' . $pegawai->foto_profil) }}"
                                        alt="Foto Profil"
                                    >
                                @else
                                    <img
                                        id="photoPreview"
                                        src=""
                                        alt="Preview Foto"
                                        style="display:none;"
                                    >
                                @endif

                                <div class="text-muted mt-1" style="font-size: 12px;">
                                    Foto saat ini
                                </div>

                            </div>

                            <input
                                type="file"
                                name="foto_profil"
                                id="foto_profil"
                                class="form-control @error('foto_profil') is-invalid @enderror"
                                accept="image/jpeg,image/png,image/webp"
                            >

                            <small class="text-muted" style="font-size: 12px;">
                                Pilih foto baru untuk mengganti foto profil.
                                Format JPG, PNG, WEBP. Maksimal 2 MB.
                            </small>

                            @error('foto_profil')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>

                    <!-- STATUS AKTIF -->
                    <div class="row mb-4">

                        <div class="col-md-12">
                            <div class="form-check form-switch">

                                <input type="hidden" name="is_active" value="0">

                                <input
                                    class="form-check-input"
                                    type="checkbox"
                                    name="is_active"
                                    id="is_active"
                                    value="1"
                                    {{ old('is_active', $pegawai->is_active) ? 'checked' : '' }}
                                >

                                <label
                                    class="form-check-label fw-semibold text-dark"
                                    for="is_active"
                                    style="font-size: 14px; margin-top: 2px;"
                                >
                                    Akun Aktif (Pegawai dapat login dan presensi)
                                </label>

                            </div>
                        </div>

                    </div>

                    <div class="d-flex justify-content-end gap-2 border-top pt-4">

                        <a href="{{ route('admin.pegawai.index') }}" class="btn btn-kembali">
                            Batal
                        </a>

                        <button type="submit" class="btn btn-simpan">
                            <i class="bi bi-save me-1"></i>
                            Simpan Perubahan
                        </button>

                    </div>

                </form>

            </div>
        </div>
    </div>
</div>

<!-- MODAL CROP -->
<div class="modal fade" id="cropModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="bi bi-crop"></i> Potong Foto Profil
                </h5>

                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <div class="text-center">
                    <img id="cropImage" src="" alt="Gambar untuk dipotong">
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    Batal
                </button>

                <button type="button" id="cropButton" class="btn btn-primary" disabled>
                    <i class="bi bi-crop"></i> Potong & Gunakan Foto
                </button>
            </div>

        </div>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.2/cropper.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const imageInput = document.getElementById('foto_profil');
    const cropModalElement = document.getElementById('cropModal');
    const cropImage = document.getElementById('cropImage');
    const cropButton = document.getElementById('cropButton');
    const photoPreview = document.getElementById('photoPreview');

    if (!imageInput || !cropModalElement || !cropImage || !cropButton) return;

    if (typeof bootstrap === 'undefined' || typeof Cropper === 'undefined') {
        console.error('Bootstrap atau CropperJS belum berhasil dimuat.');
        return;
    }

    document.body.appendChild(cropModalElement);

    const cropModal = bootstrap.Modal.getOrCreateInstance(cropModalElement);

    let cropper = null;
    let imageUrl = null;
    let originalFile = null;
    let cropCompleted = false;
    let previewUrl = null;

    function destroyCropper() {
        if (cropper) {
            cropper.destroy();
            cropper = null;
        }

        cropButton.disabled = true;
    }

    function revokeImageUrl() {
        if (imageUrl) {
            URL.revokeObjectURL(imageUrl);
            imageUrl = null;
        }
    }

    function resetFileInput() {
        const transfer = new DataTransfer();

        imageInput.files = transfer.files;
        cropCompleted = false;
    }

    imageInput.addEventListener('change', function () {

        const file = imageInput.files[0];

        if (!file) return;

        const allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];

        if (!allowedTypes.includes(file.type)) {
            alert('Format foto harus JPG, PNG, atau WEBP.');
            resetFileInput();
            return;
        }

        if (file.size > 2 * 1024 * 1024) {
            alert('Ukuran foto maksimal 2 MB.');
            resetFileInput();
            return;
        }

        destroyCropper();
        revokeImageUrl();

        originalFile = file;
        imageUrl = URL.createObjectURL(file);

        cropImage.onload = function () {
            cropButton.disabled = false;
            cropModal.show();
        };

        cropImage.onerror = function () {
            alert('Gambar gagal dibuka.');
            resetFileInput();
            revokeImageUrl();
        };

        cropImage.src = imageUrl;
    });

    cropModalElement.addEventListener('shown.bs.modal', function () {

        destroyCropper();

        cropper = new Cropper(cropImage, {
            aspectRatio: 1,
            viewMode: 1,
            dragMode: 'move',
            autoCropArea: 0.9,
            responsive: true,
            restore: false,
            guides: true,
            center: true,
            highlight: true,
            background: false,
            movable: true,
            zoomable: true,
            zoomOnWheel: true,
            cropBoxMovable: true,
            cropBoxResizable: true,
            minCropBoxWidth: 100,
            minCropBoxHeight: 100
        });

        cropButton.disabled = false;
    });

    cropButton.addEventListener('click', function () {

        if (!cropper || !originalFile) return;

        const canvas = cropper.getCroppedCanvas({
            width: 300,
            height: 300,
            fillColor: '#ffffff',
            imageSmoothingEnabled: true,
            imageSmoothingQuality: 'high'
        });

        if (!canvas) {
            alert('Gagal memotong foto.');
            return;
        }

        cropButton.disabled = true;

        canvas.toBlob(function (blob) {

            if (!blob) {
                alert('Gagal memproses foto.');
                cropButton.disabled = false;
                return;
            }

            const croppedFile = new File(
                [blob],
                'foto-profil.png',
                { type: 'image/png', lastModified: Date.now() }
            );

            const transfer = new DataTransfer();
            transfer.items.add(croppedFile);

            imageInput.files = transfer.files;

            if (previewUrl) {
                URL.revokeObjectURL(previewUrl);
            }

            previewUrl = URL.createObjectURL(blob);

            photoPreview.src = previewUrl;
            photoPreview.style.display = 'inline-block';

            cropCompleted = true;

            cropModal.hide();

        }, 'image/png');
    });

    cropModalElement.addEventListener('hidden.bs.modal', function () {

        destroyCropper();

        cropImage.onload = null;
        cropImage.onerror = null;

        revokeImageUrl();

        if (!cropCompleted) {
            resetFileInput();
        }

        originalFile = null;
    });

});
</script>

@endsection
