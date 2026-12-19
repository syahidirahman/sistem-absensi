@extends('layouts.admin')

@section('title', 'Profil Admin')

@section('content')

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.2/cropper.min.css">

<style>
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

    input[type="password"]::-ms-reveal,
    input[type="password"]::-ms-clear {
        display: none;
    }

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

    #cropModal {
        z-index: 1055;
    }

    .modal-backdrop {
        z-index: 1050;
    }

    #cropModal .modal-dialog {
        max-width: 500px;
        width: calc(100% - 30px);
    }

    #cropModal .modal-body {
        overflow: hidden;
    }

    #cropImage {
        display: block;
        max-width: 100%;
    }

    @media (max-width: 576px) {
        .card-body {
            padding: 20px !important;
        }

        .card-header {
            padding: 16px 20px;
        }

        #cropModal .modal-dialog {
            margin: 15px auto;
        }
    }
</style>

<div class="row justify-content-center">
    <div class="col-md-10 col-lg-8">

        <div class="card border-0 shadow-sm" style="border-radius: 8px;">

            <div class="card-header">
                <h5 class="mb-0 fw-bold" style="color: #1b2636;">
                    <i class="bi bi-person-circle me-2"></i>
                    Profil Administrator
                </h5>
            </div>

            <div class="card-body p-4">

                <form
                    action="{{ route('admin.profile.update') }}"
                    method="POST"
                    enctype="multipart/form-data"
                    autocomplete="off">

                    @csrf
                    @method('PUT')

                    <!-- Foto Profil -->
                    <div class="text-center mb-4 pb-3 border-bottom">

                        @if(auth()->user()->foto_profil)

                            <img
                                src="{{ asset('storage/' . auth()->user()->foto_profil) }}"
                                id="previewAvatar"
                                class="profile-avatar-large mb-3"
                                alt="Foto Profil">

                            <div
                                id="avatarPlaceholder"
                                class="profile-avatar-placeholder mb-3 d-none">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </div>

                        @else

                            <img
                                src=""
                                id="previewAvatar"
                                class="profile-avatar-large mb-3 d-none"
                                alt="Foto Profil">

                            <div
                                id="avatarPlaceholder"
                                class="profile-avatar-placeholder mb-3">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </div>

                        @endif

                        <div class="mt-2">

                            <label for="foto_profil" class="btn btn-sm btn-outline-secondary px-3">
                                <i class="bi bi-camera me-1"></i>
                                Ganti Foto Profil
                            </label>

                            <input
                                type="file"
                                id="foto_profil"
                                class="d-none"
                                accept="image/jpeg,image/png,image/webp">

                            <input
                                type="hidden"
                                name="foto_profil_crop"
                                id="foto_profil_crop">

                            <div class="text-muted mt-2" style="font-size: 12px;">
                                Format: JPG, PNG, WEBP. Maksimal 2MB.
                            </div>

                            @error('foto_profil_crop')
                                <div class="text-danger small mt-1">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>
                    </div>

                    <!-- Informasi Akun -->
                    <div class="section-title">
                        <i class="bi bi-person-lines-fill me-2"></i>
                        Informasi Akun
                    </div>

                    <div class="row mb-4">

                        <div class="col-md-6">
                            <label class="form-label">Nama Lengkap</label>

                            <input
                                type="text"
                                name="name"
                                class="form-control @error('name') is-invalid @enderror"
                                value="{{ old('name', auth()->user()->name) }}"
                                required>

                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Email</label>

                            <input
                                type="email"
                                name="email"
                                class="form-control @error('email') is-invalid @enderror"
                                value="{{ old('email', auth()->user()->email) }}"
                                required>

                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>

                    <!-- Keamanan -->
                    <div class="section-title">
                        <i class="bi bi-shield-lock me-2"></i>
                        Ganti Password
                    </div>

                    <div class="row mb-4">

                        <div class="col-md-6">
                            <label class="form-label">Password Baru</label>

                            <div class="input-group">
                                <input
                                    type="password"
                                    name="password"
                                    id="password"
                                    class="form-control @error('password') is-invalid @enderror"
                                    placeholder="Kosongkan jika tidak diubah"
                                    autocomplete="new-password"
                                    value="">

                                <button
                                    type="button"
                                    class="input-group-text eye-icon"
                                    aria-label="Tampilkan atau sembunyikan password baru"
                                    onclick="togglePassword('password', 'toggleIcon1')">
                                    <i class="bi bi-eye" id="toggleIcon1" aria-hidden="true"></i>
                                </button>
                            </div>

                            @error('password')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Konfirmasi Password Baru</label>

                            <div class="input-group">
                                <input
                                    type="password"
                                    name="password_confirmation"
                                    id="password_confirmation"
                                    class="form-control"
                                    placeholder="Ulangi password baru"
                                    autocomplete="new-password"
                                    value="">

                                <button
                                    type="button"
                                    class="input-group-text eye-icon"
                                    aria-label="Tampilkan atau sembunyikan konfirmasi password baru"
                                    onclick="togglePassword('password_confirmation', 'toggleIcon2')">
                                    <i class="bi bi-eye" id="toggleIcon2" aria-hidden="true"></i>
                                </button>
                            </div>
                        </div>

                    </div>

                    <!-- Tombol Aksi -->
                    <div class="d-flex justify-content-end gap-2 border-top pt-4">

                        <a href="{{ route('admin.dashboard') }}" class="btn btn-kembali">
                            Batal
                        </a>

                        <button type="submit" class="btn btn-maroon">
                            <i class="bi bi-save me-1"></i>
                            Simpan Perubahan
                        </button>

                    </div>

                </form>

            </div>
        </div>

    </div>
</div>

<!-- Modal Crop Foto Profil -->
<div
    class="modal fade"
    id="cropModal"
    tabindex="-1"
    aria-labelledby="cropModalLabel"
    aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title" id="cropModalLabel">
                    Atur Foto Profil
                </h5>

                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal"
                    aria-label="Tutup">
                </button>
            </div>

            <div class="modal-body">

                <div style="width: 100%; max-height: 400px; overflow: hidden;">
                    <img
                        id="cropImage"
                        src=""
                        alt="Foto yang akan dipotong">
                </div>

                <p class="text-muted small mt-3 mb-0">
                    Geser atau perbesar foto untuk mengatur posisi yang diinginkan.
                </p>

            </div>

            <div class="modal-footer">

                <button
                    type="button"
                    class="btn btn-kembali"
                    data-bs-dismiss="modal">
                    Batal
                </button>

                <button
                    type="button"
                    class="btn btn-maroon"
                    id="cropButton"
                    disabled>
                    <i class="bi bi-check-circle me-1"></i>
                    Gunakan Foto
                </button>

            </div>

        </div>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.2/cropper.min.js"></script>

<script>
    // Toggle Password
    function togglePassword(inputId, iconId) {
        const input = document.getElementById(inputId);
        const icon = document.getElementById(iconId);

        if (!input || !icon) return;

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

    document.addEventListener('DOMContentLoaded', function () {

        const imageInput = document.getElementById('foto_profil');
        const cropImage = document.getElementById('cropImage');
        const cropButton = document.getElementById('cropButton');
        const cropModalElement = document.getElementById('cropModal');
        const fotoProfilCrop = document.getElementById('foto_profil_crop');
        const previewAvatar = document.getElementById('previewAvatar');
        const avatarPlaceholder = document.getElementById('avatarPlaceholder');

        if (
            !imageInput ||
            !cropImage ||
            !cropButton ||
            !cropModalElement ||
            !fotoProfilCrop ||
            !previewAvatar
        ) {
            console.error('Elemen foto profil tidak ditemukan.');
            return;
        }

        if (typeof bootstrap === 'undefined') {
            console.error('Bootstrap JS belum dimuat.');
            return;
        }

        if (typeof Cropper === 'undefined') {
            console.error('CropperJS belum berhasil dimuat.');
            return;
        }

        // Pindahkan modal langsung ke body
        document.body.appendChild(cropModalElement);

        const cropModal = new bootstrap.Modal(cropModalElement, {
            backdrop: true,
            keyboard: true,
            focus: true
        });

        let cropper = null;
        let selectedObjectUrl = null;
        let imageReady = false;

        function destroyCropper() {
            if (cropper) {
                cropper.destroy();
                cropper = null;
            }
        }

        function showError(message) {
            if (typeof window.showToast === 'function') {
                window.showToast(message, 'error');
            } else {
                alert(message);
            }
        }

        function showSuccess(message) {
            if (typeof window.showToast === 'function') {
                window.showToast(message, 'success');
            }
        }

        // Pilih foto
        imageInput.addEventListener('change', function (event) {

            const file = event.target.files[0];

            if (!file) return;

            const allowedTypes = [
                'image/jpeg',
                'image/png',
                'image/webp'
            ];

            if (!allowedTypes.includes(file.type)) {
                showError('Format foto harus JPG, PNG, atau WEBP.');
                imageInput.value = '';
                return;
            }

            if (file.size > 2 * 1024 * 1024) {
                showError('Ukuran foto maksimal 2 MB.');
                imageInput.value = '';
                return;
            }

            destroyCropper();

            imageReady = false;
            cropButton.disabled = true;

            if (selectedObjectUrl) {
                URL.revokeObjectURL(selectedObjectUrl);
                selectedObjectUrl = null;
            }

            selectedObjectUrl = URL.createObjectURL(file);

            cropImage.onload = function () {

                imageReady = true;
                cropButton.disabled = false;

                cropModal.show();
            };

            cropImage.onerror = function () {

                imageReady = false;

                showError('Gambar tidak dapat dibaca. Silakan pilih foto lain.');

                if (selectedObjectUrl) {
                    URL.revokeObjectURL(selectedObjectUrl);
                    selectedObjectUrl = null;
                }

                cropImage.removeAttribute('src');
                imageInput.value = '';
            };

            cropImage.src = selectedObjectUrl;
        });

        // Aktifkan Cropper setelah modal terbuka
        cropModalElement.addEventListener('shown.bs.modal', function () {

            if (!imageReady || !cropImage.complete || !cropImage.naturalWidth) {
                return;
            }

            destroyCropper();

            try {

                cropper = new Cropper(cropImage, {
                    aspectRatio: 1,
                    viewMode: 1,
                    dragMode: 'move',
                    autoCropArea: 1,
                    responsive: true,
                    restore: false,
                    guides: true,
                    center: true,
                    highlight: false,
                    background: false,
                    movable: true,
                    zoomable: true,
                    zoomOnWheel: true,
                    cropBoxMovable: true,
                    cropBoxResizable: true,
                    minCropBoxWidth: 100,
                    minCropBoxHeight: 100
                });

            } catch (error) {

                console.error('Cropper error:', error);

                showError('Gagal membuka pengaturan foto.');
                cropModal.hide();
            }
        });

        // Gunakan hasil crop
        cropButton.addEventListener('click', function () {

            if (!cropper) {
                showError('Tunggu sampai foto selesai diproses.');
                return;
            }

            try {

                const canvas = cropper.getCroppedCanvas({
                    width: 300,
                    height: 300,
                    imageSmoothingEnabled: true,
                    imageSmoothingQuality: 'high'
                });

                if (!canvas) {
                    showError('Gagal memproses foto.');
                    return;
                }

                const croppedImage = canvas.toDataURL('image/png');

                fotoProfilCrop.value = croppedImage;

                previewAvatar.src = croppedImage;
                previewAvatar.classList.remove('d-none');

                if (avatarPlaceholder) {
                    avatarPlaceholder.classList.add('d-none');
                }

                cropModal.hide();

                showSuccess('Foto berhasil dipotong. Silakan simpan perubahan.');

            } catch (error) {

                console.error('Gagal memotong foto:', error);

                showError('Terjadi kesalahan saat memproses foto.');
            }
        });

        // Bersihkan Cropper ketika modal ditutup
        cropModalElement.addEventListener('hidden.bs.modal', function () {

            destroyCropper();

            imageInput.value = '';
            cropButton.disabled = true;
            imageReady = false;

            cropImage.onload = null;
            cropImage.onerror = null;
            cropImage.removeAttribute('src');

            if (selectedObjectUrl) {
                URL.revokeObjectURL(selectedObjectUrl);
                selectedObjectUrl = null;
            }
        });

    });
</script>

@endsection
