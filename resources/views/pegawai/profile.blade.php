@extends('layouts.pegawai')

@section('title', 'Profil Saya')

@section('content')

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.2/cropper.min.css">

<style>
    .profile-avatar {
        width: 150px;
        height: 150px;
        object-fit: cover;
        border-radius: 50%;
        border: 3px solid #ddd;
    }

    .profile-avatar-placeholder {
        width: 150px;
        height: 150px;
        font-size: 50px;
        border-radius: 50%;
    }

    #cropImage {
        display: block;
        max-width: 100%;
        max-height: 65vh;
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

    #cropModal .cropper-container {
        max-width: 100%;
    }
</style>

<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card">
            <div class="card-header">
                <h4><i class="bi bi-person-circle"></i> Profil Saya</h4>
            </div>

            <div class="card-body">

                @if(session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                <form
                    id="profileForm"
                    action="{{ route('pegawai.profile.update') }}"
                    method="POST"
                    enctype="multipart/form-data"
                    autocomplete="off"
                >
                    @csrf
                    @method('PUT')

                    <!-- FOTO PROFIL -->
                    <div class="text-center mb-4">

                        @if($user->foto_profil)
                            <img
                                src="{{ asset('storage/' . $user->foto_profil) }}"
                                id="previewAvatar"
                                class="profile-avatar img-thumbnail"
                                alt="Foto Profil"
                            >
                        @else
                            <div
                                id="previewAvatar"
                                class="profile-avatar-placeholder bg-primary d-inline-flex align-items-center justify-content-center text-white"
                            >
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </div>
                        @endif

                    </div>

                    <!-- NIP -->
                    <div class="mb-3">
                        <label class="form-label">NIP</label>
                        <input
                            type="text"
                            class="form-control"
                            value="{{ $user->nip }}"
                            disabled
                            readonly
                        >
                        <small class="text-muted">
                            NIP tidak dapat diubah
                        </small>
                    </div>

                    <!-- NAMA -->
                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap</label>

                        <input
                            type="text"
                            name="name"
                            class="form-control @error('name') is-invalid @enderror"
                            value="{{ old('name', $user->name) }}"
                            required
                        >

                        @error('name')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <!-- EMAIL -->
                    <div class="mb-3">
                        <label class="form-label">Email</label>

                        <input
                            type="email"
                            name="email"
                            class="form-control @error('email') is-invalid @enderror"
                            value="{{ old('email', $user->email) }}"
                            required
                        >

                        @error('email')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <!-- FOTO PROFIL -->
                    <div class="mb-3">
                        <label class="form-label">Foto Profil</label>

                        <input
                            type="file"
                            id="imageInput"
                            class="form-control"
                            accept="image/jpeg,image/png,image/webp"
                        >

                        <small class="text-muted">
                            Format JPG, PNG, WEBP. Maksimal 2 MB. Pilih gambar lalu potong sesuai keinginan.
                        </small>

                        <input
                            type="hidden"
                            name="foto_profil_crop"
                            id="foto_profil_crop"
                        >
                        @error('foto_profil_crop')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <hr>

                    <!-- PASSWORD -->
                    <div class="mb-3">
                        <label class="form-label">
                            Password Baru (kosongkan jika tidak ingin mengubah)
                        </label>

                        <input
                            type="password"
                            name="password"
                            class="form-control @error('password') is-invalid @enderror"
                            placeholder="Masukkan password baru"
                            autocomplete="new-password"
                            value=""
                        >

                        @error('password')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <!-- KONFIRMASI PASSWORD -->
                    <div class="mb-3">
                        <label class="form-label">
                            Konfirmasi Password Baru
                        </label>

                        <input
                            type="password"
                            name="password_confirmation"
                            class="form-control"
                            placeholder="Konfirmasi password baru"
                            autocomplete="new-password"
                            value=""
                        >
                    </div>

                    <!-- TOMBOL -->
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">

                        <a
                            href="{{ route('pegawai.dashboard') }}"
                            class="btn btn-secondary me-md-2"
                        >
                            <i class="bi bi-arrow-left"></i>
                            Kembali
                        </a>

                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save"></i>
                            Simpan Perubahan
                        </button>

                    </div>

                </form>
            </div>
        </div>
    </div>
</div>

<!-- MODAL CROP FOTO -->
<div
    class="modal fade"
    id="cropModal"
    tabindex="-1"
    aria-hidden="true"
>
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="bi bi-crop"></i>
                    Potong Foto Profil
                </h5>

                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal"
                    aria-label="Tutup"
                ></button>
            </div>

            <div class="modal-body">
                <div class="text-center">
                    <img
                        id="cropImage"
                        src=""
                        alt="Gambar untuk dipotong"
                    >
                </div>
            </div>

            <div class="modal-footer">

                <button
                    type="button"
                    class="btn btn-secondary"
                    data-bs-dismiss="modal"
                >
                    Batal
                </button>

                <button
                    type="button"
                    id="cropButton"
                    class="btn btn-primary"
                    disabled
                >
                    <i class="bi bi-crop"></i>
                    Potong & Upload
                </button>

            </div>

        </div>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.2/cropper.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const imageInput = document.getElementById('imageInput');
    const cropModalElement = document.getElementById('cropModal');
    const cropImage = document.getElementById('cropImage');
    const cropButton = document.getElementById('cropButton');
    const fotoProfilCrop = document.getElementById('foto_profil_crop');
    const previewAvatar = document.getElementById('previewAvatar');
    const profileForm = document.getElementById('profileForm');

    if (!imageInput || !cropModalElement || !cropImage ||
        !cropButton || !fotoProfilCrop || !previewAvatar ||
        !profileForm) {
        return;
    }

    if (typeof bootstrap === 'undefined' ||
        typeof Cropper === 'undefined') {
        console.error('Bootstrap atau CropperJS belum berhasil dimuat.');
        return;
    }

    // Pindahkan modal ke body agar tidak terpengaruh parent layout.
    document.body.appendChild(cropModalElement);

    const cropModal = bootstrap.Modal.getOrCreateInstance(
        cropModalElement
    );

    let cropper = null;
    let imageUrl = null;
    let pendingImage = null;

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

    // PILIH FOTO
    imageInput.addEventListener('change', function (event) {

        const file = event.target.files[0];

        if (!file) return;

        const allowedTypes = [
            'image/jpeg',
            'image/png',
            'image/webp'
        ];

        if (!allowedTypes.includes(file.type)) {
            if (typeof window.showToast === 'function') {
                window.showToast(
                    'Format foto harus JPG, PNG, atau WEBP.',
                    'error'
                );
            } else {
                alert('Format foto harus JPG, PNG, atau WEBP.');
            }

            imageInput.value = '';
            return;
        }

        if (file.size > 2 * 1024 * 1024) {
            if (typeof window.showToast === 'function') {
                window.showToast(
                    'Ukuran foto maksimal 2 MB.',
                    'error'
                );
            } else {
                alert('Ukuran foto maksimal 2 MB.');
            }

            imageInput.value = '';
            return;
        }

        destroyCropper();
        revokeImageUrl();

        pendingImage = file;
        imageUrl = URL.createObjectURL(file);

        cropImage.onload = function () {
            cropButton.disabled = false;
            cropModal.show();
        };

        cropImage.onerror = function () {
            revokeImageUrl();
            pendingImage = null;
            imageInput.value = '';

            if (typeof window.showToast === 'function') {
                window.showToast(
                    'Gambar gagal dibuka.',
                    'error'
                );
            } else {
                alert('Gambar gagal dibuka.');
            }
        };

        cropImage.src = imageUrl;
    });

    // INISIALISASI CROPPER SETELAH MODAL TERBUKA
    cropModalElement.addEventListener(
        'shown.bs.modal',
        function () {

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
                minCropBoxHeight: 100,
                checkOrientation: true
            });

            cropButton.disabled = false;
        }
    );

    // POTONG FOTO
    cropButton.addEventListener('click', function () {

        if (!cropper) return;

        const canvas = cropper.getCroppedCanvas({
            width: 300,
            height: 300,
            fillColor: '#ffffff',
            imageSmoothingEnabled: true,
            imageSmoothingQuality: 'high'
        });

        if (!canvas) {
            if (typeof window.showToast === 'function') {
                window.showToast(
                    'Gagal memotong foto.',
                    'error'
                );
            } else {
                alert('Gagal memotong foto.');
            }

            return;
        }

        const croppedImage = canvas.toDataURL('image/png');

        // Simpan hasil crop ke hidden input.
        fotoProfilCrop.value = croppedImage;

        // Jika sebelumnya elemen berupa DIV, ubah menjadi IMG.
        if (previewAvatar.tagName !== 'IMG') {

            const newImage = document.createElement('img');

            newImage.id = 'previewAvatar';
            newImage.alt = 'Foto Profil';
            newImage.className = 'profile-avatar img-thumbnail';

            previewAvatar.replaceWith(newImage);

        }

        const currentPreview = document.getElementById('previewAvatar');

        currentPreview.src = croppedImage;

        cropModal.hide();

        imageInput.value = '';
        pendingImage = null;
    });

    // BERSIHKAN CROPPER KETIKA MODAL DITUTUP
    cropModalElement.addEventListener(
        'hidden.bs.modal',
        function () {

            destroyCropper();

            cropImage.onload = null;
            cropImage.onerror = null;

            revokeImageUrl();

            pendingImage = null;
        }
    );

    // CEGAH SUBMIT KETIKA PROSES CROP BELUM SELESAI
    profileForm.addEventListener('submit', function () {

        // Foto hasil crop dikirim melalui foto_profil_crop.
        // Tidak mengubah proses submit form yang sudah ada.

    });

});
</script>

@endsection
