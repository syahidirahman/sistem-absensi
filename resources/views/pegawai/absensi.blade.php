@extends('layouts.pegawai')

@section('title', 'Presensi Wajah')

@section('content')
<style>
    .video-container {
        position: relative;
        display: inline-block;
        width: 100%;
        max-width: 450px;
        margin: 0 auto;
    }
    video {
        width: 100%;
        border: 3px solid #e2e8f0;
        border-radius: 15px;
        background: #000;
        transform: scaleX(-1); /* Efek cermin */
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    }
    #overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        transform: scaleX(-1);
        border-radius: 15px;
    }
    .btn-checkin {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: white;
        font-weight: bold;
        border-radius: 10px;
        padding: 12px 30px;
        border: none;
        transition: 0.3s;
    }
    .btn-checkout {
        background: linear-gradient(135deg, #ef4444 0%, #b91c1c 100%);
        color: white;
        font-weight: bold;
        border-radius: 10px;
        padding: 12px 30px;
        border: none;
        transition: 0.3s;
    }
    .btn-checkin:disabled, .btn-checkout:disabled {
        background: #cbd5e1;
        color: #64748b;
        cursor: not-allowed;
        transform: none;
        box-shadow: none;
    }
    .status-box {
        border-radius: 10px;
        padding: 15px;
        font-weight: bold;
        font-size: 16px;
        transition: 0.3s;
    }
    .status-waiting { background: #fef3c7; color: #92400e; border: 1px solid #fde68a; }
    .status-processing { background: #dbeafe; color: #1e40af; border: 1px solid #bfdbfe; }
    .status-success { background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
    .status-error { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }

    #overlay {
        pointer-events: none;
        filter: drop-shadow(0 0 5px rgba(52, 211, 153, 0.18));
    }

</style>

<div class="container py-4">
    <!-- Header Halaman -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-dark mb-1"><i class="bi bi-camera-video-fill text-primary me-2"></i>Presensi Wajah</h3>
            <p class="text-muted mb-0">Pastikan pencahayaan cukup dan wajah terlihat jelas.</p>
        </div>
        <a href="{{ route('pegawai.dashboard') }}" class="btn btn-outline-secondary fw-bold">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Dashboard
        </a>
    </div>

    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card border-0 shadow-sm" style="border-radius: 20px;">
                <div class="card-body text-center p-4">

                    <h5 class="fw-bold mb-4">Halo, <span class="text-primary">{{ auth()->user()->name }}</span></h5>

                    @if(now()->isWeekend())
                        <!-- TAMPILAN JIKA HARI LIBUR -->
                        <div class="py-5">
                            <i class="bi bi-calendar-x text-danger" style="font-size: 5rem;"></i>
                            <h3 class="mt-3 fw-bold">Hari Ini Libur!</h3>
                            <p class="text-muted">Anda tidak perlu melakukan presensi pada hari Sabtu & Minggu.</p>
                            <a href="{{ route('pegawai.dashboard') }}" class="btn btn-secondary mt-3">Kembali ke Dashboard</a>
                        </div>
                    @else
                        <!-- TAMPILAN KAMERA DAN TOMBOL PRESENSI -->

                        <!-- Kamera -->
                        <div class="video-container mb-4">
                            <video id="video" autoplay muted></video>
                            <canvas id="overlay"></canvas>
                        </div>
                        <canvas id="canvas" style="display:none;"></canvas>

                        <!-- Tombol Aksi -->
                        <div class="d-flex justify-content-center gap-3 mb-4">
                            <button id="checkInBtn" class="btn-checkin" {{ $isCheckedIn || $isCheckedOut ? 'disabled' : '' }}>
                                <i class="bi bi-box-arrow-in-right me-1"></i> Check-In
                            </button>
                            <button id="checkOutBtn" class="btn-checkout" {{ !$isCheckedIn || $isCheckedOut ? 'disabled' : '' }}>
                                <i class="bi bi-box-arrow-right me-1"></i> Check-Out
                            </button>
                        </div>

                        <!-- Status -->
                        <div id="status" class="status-box status-waiting mb-3">
                            ⏳ Menyiapkan kamera...
                        </div>

                        <!-- Lokasi -->
                        <div class="text-muted small bg-light py-2 rounded">
                            <i class="bi bi-geo-alt-fill text-danger me-1"></i>
                            Lokasi: <span id="location">(menunggu)</span>
                        </div>

                        <!-- JAVASCRIPT Presensi -->
                        <script src="https://cdn.jsdelivr.net/npm/face-api.js@0.22.2/dist/face-api.min.js"></script>
<script>


const video = document.getElementById('video');
const overlay = document.getElementById('overlay');
const canvas = document.getElementById('canvas');
const statusDiv = document.getElementById('status');
const locationDiv = document.getElementById('location');
const checkInBtn = document.getElementById('checkInBtn');
const checkOutBtn = document.getElementById('checkOutBtn');

let currentLocation = null;
let currentDescriptor = null;
let isVerified = false;
let isProcessing = false;

let isCheckedIn = {{ $isCheckedIn ? 'true' : 'false' }};
let isCheckedOut = {{ $isCheckedOut ? 'true' : 'false' }};

const csrfToken = '{{ csrf_token() }}';
const VERIFY_URL = '{{ route("pegawai.absensi.verify") }}';
const CHECKIN_URL = '{{ route("pegawai.absensi.check-in") }}';
const CHECKOUT_URL = '{{ route("pegawai.absensi.check-out") }}';

// Pengaturan deteksi gerakan kepala
const CALIBRATION_SAMPLES = 20;
const MOVEMENT_THRESHOLD = 0.12;
const CENTER_THRESHOLD = 0.055;
const REQUIRED_FRAMES = 2;
const FACE_LOST_TOLERANCE = 2500;

let baselineSamples = [];
let headBaseline = null;
let smoothedHeadPosition = null;

let movementDetected = false;
let movementFrames = 0;
let centerFrames = 0;
let lastFaceDetectedAt = Date.now();

let detectionBusy = false;
let verificationBusy = false;


    // Visualisasi kotak deteksi wajah bergaya modern
    function drawFaceFrame(ctx, result, canvasElement) {
        if (!result || !result.detection || !result.detection.box) return;

        const box = result.detection.box;
        const score = result.detection.score || 0;
        const x = box.x;
        const y = box.y;
        const w = box.width;
        const h = box.height;
        const corner = Math.max(14, Math.min(24, w * 0.18));

        ctx.save();
        ctx.lineWidth = 3;
        ctx.strokeStyle = '#34D399';
        ctx.shadowColor = 'rgba(52, 211, 153, 0.75)';
        ctx.shadowBlur = 12;
        ctx.lineCap = 'round';

        // Empat sudut, bukan kotak biru penuh
        ctx.beginPath();
        ctx.moveTo(x, y + corner); ctx.lineTo(x, y); ctx.lineTo(x + corner, y);
        ctx.moveTo(x + w - corner, y); ctx.lineTo(x + w, y); ctx.lineTo(x + w, y + corner);
        ctx.moveTo(x + w, y + h - corner); ctx.lineTo(x + w, y + h); ctx.lineTo(x + w - corner, y + h);
        ctx.moveTo(x + corner, y + h); ctx.lineTo(x, y + h); ctx.lineTo(x, y + h - corner);
        ctx.stroke();

        // Garis pemindaian halus
        const scanProgress = (Date.now() % 1800) / 1800;
        const scanY = y + 8 + ((h - 16) * scanProgress);
        ctx.shadowBlur = 7;
        ctx.globalAlpha = 0.75;
        ctx.lineWidth = 1.5;
        ctx.beginPath();
        ctx.moveTo(x + 5, scanY);
        ctx.lineTo(x + w - 5, scanY);
        ctx.stroke();

        // Label status dan confidence
        ctx.globalAlpha = 1;
        ctx.shadowBlur = 0;
        const labelText = `FACE DETECTED  ${Math.round(score * 100)}%`;
        ctx.font = '600 11px Arial, sans-serif';
        const labelWidth = Math.max(116, ctx.measureText(labelText).width + 20);
        const labelHeight = 27;
        const labelX = Math.max(4, Math.min(x, canvasElement.width - labelWidth - 4));
        const labelY = Math.max(4, y - labelHeight - 8);

        ctx.fillStyle = 'rgba(6, 95, 70, 0.96)';
        ctx.beginPath();
        ctx.roundRect(labelX, labelY, labelWidth, labelHeight, 7);
        ctx.fill();

        // Overlay pada video menggunakan efek mirror; balik teks agar tetap terbaca.
        ctx.save();
        ctx.translate((2 * labelX) + labelWidth, 0);
        ctx.scale(-1, 1);
        ctx.fillStyle = '#ECFDF5';
        ctx.textBaseline = 'middle';
        ctx.fillText(labelText, labelX + 10, labelY + (labelHeight / 2));
        ctx.restore();

        ctx.restore();
    }

// ==========================================
// STATUS
// ==========================================

function updateStatus(text, type) {
    statusDiv.innerText = text;
    statusDiv.className = `status-box status-${type} mb-3`;
}

// ==========================================
// RESET KALIBRASI
// ==========================================

function resetHeadCalibration() {
    baselineSamples = [];
    headBaseline = null;
    smoothedHeadPosition = null;

    movementDetected = false;
    movementFrames = 0;
    centerFrames = 0;
}

// ==========================================
// MENGAMBIL POSISI KEPALA
// ==========================================

function getHeadPosition(landmarks) {
    const nose = landmarks.getNose();
    const leftEye = landmarks.getLeftEye();
    const rightEye = landmarks.getRightEye();

    if (!nose.length || !leftEye.length || !rightEye.length) {
        return null;
    }

    const noseCenter = nose[3];

    const leftEyeCenter = {
        x: leftEye.reduce((sum, point) => sum + point.x, 0) / leftEye.length,
        y: leftEye.reduce((sum, point) => sum + point.y, 0) / leftEye.length
    };

    const rightEyeCenter = {
        x: rightEye.reduce((sum, point) => sum + point.x, 0) / rightEye.length,
        y: rightEye.reduce((sum, point) => sum + point.y, 0) / rightEye.length
    };

    const eyeCenterX = (leftEyeCenter.x + rightEyeCenter.x) / 2;
    const eyeDistance = Math.abs(rightEyeCenter.x - leftEyeCenter.x);

    if (eyeDistance < 1) {
        return null;
    }

    return (noseCenter.x - eyeCenterX) / eyeDistance;
}

// ==========================================
// DETEKSI GERAKAN KEPALA
// ==========================================

function updateHeadMovement(position) {

    // Tahap 1: Mengambil posisi awal wajah
    if (headBaseline === null) {

        baselineSamples.push(position);

        updateStatus(
            `Kalibrasi wajah ${baselineSamples.length}/${CALIBRATION_SAMPLES}. Hadapkan wajah ke kamera.`,
            'processing'
        );

        if (baselineSamples.length >= CALIBRATION_SAMPLES) {

            const sorted = [...baselineSamples].sort((a, b) => a - b);

            headBaseline = sorted[
                Math.floor(sorted.length / 2)
            ];

            smoothedHeadPosition = headBaseline;

            updateStatus(
                'Posisi awal tersimpan. Gerakkan kepala sedikit ke kiri atau kanan.',
                'waiting'
            );
        }

        return false;
    }

    // Tahap 2: Menghaluskan perubahan posisi
    smoothedHeadPosition =
        (smoothedHeadPosition * 0.55) +
        (position * 0.45);

    const movement = smoothedHeadPosition - headBaseline;
    const absoluteMovement = Math.abs(movement);

    // Tahap 3: Mendeteksi gerakan kepala
    if (!movementDetected) {

        if (absoluteMovement >= MOVEMENT_THRESHOLD) {

            movementFrames++;

            if (movementFrames >= REQUIRED_FRAMES) {

                movementDetected = true;
                movementFrames = 0;

                updateStatus(
                    'Gerakan terdeteksi. Kembalikan kepala ke posisi tengah.',
                    'processing'
                );
            }

        } else {

            movementFrames = 0;

            updateStatus(
                'Gerakkan kepala sedikit ke kiri atau kanan.',
                'waiting'
            );
        }

    } else {

        // Tahap 4: Mendeteksi kepala kembali ke tengah
        if (absoluteMovement <= CENTER_THRESHOLD) {

            centerFrames++;

            if (centerFrames >= REQUIRED_FRAMES) {
                return true;
            }

            updateStatus(
                'Bagus! Pertahankan posisi kepala di tengah.',
                'processing'
            );

        } else {

            centerFrames = 0;

            updateStatus(
                'Kembalikan kepala ke posisi tengah.',
                'processing'
            );
        }
    }

    return false;
}

// ==========================================
// AKSES KAMERA
// ==========================================

async function startCamera() {

    try {

        const stream = await navigator.mediaDevices.getUserMedia({
            video: {
                facingMode: 'user',
                width: { ideal: 640 },
                height: { ideal: 480 }
            }
        });

        video.srcObject = stream;

        await video.play();

        updateStatus(
            'Kamera aktif. Posisikan wajah di tengah.',
            'waiting'
        );

        return true;

    } catch (err) {

        console.error('Kamera gagal:', err);

        updateStatus(
            'Kamera tidak dapat diakses. Periksa izin kamera.',
            'error'
        );

        return false;
    }
}

// ==========================================
// MEMUAT MODEL FACE API
// ==========================================

async function loadModels() {
    const modelSources = [
        '{{ asset("models") }}',
        'https://raw.githubusercontent.com/justadudewhohacks/face-api.js/master/weights'
    ];

    for (const modelUrl of modelSources) {
        try {
            await faceapi.nets.tinyFaceDetector.loadFromUri(modelUrl);
            await faceapi.nets.faceLandmark68Net.loadFromUri(modelUrl);
            await faceapi.nets.faceRecognitionNet.loadFromUri(modelUrl);
            return true;
        } catch (err) {
            console.warn('Gagal memuat model dari ' + modelUrl, err);
        }
    }

    updateStatus(
        'Gagal memuat model deteksi wajah.',
        'error'
    );

    return false;
}

// ==========================================
// DETEKSI WAJAH REAL-TIME
// ==========================================

async function startRealTimeDetection() {

    const options = new faceapi.TinyFaceDetectorOptions({
        inputSize: 320,
        scoreThreshold: 0.4
    });

    const displaySize = {
        width: video.clientWidth,
        height: video.clientHeight
    };

    faceapi.matchDimensions(overlay, displaySize);

    const ctx = overlay.getContext('2d');

    setInterval(async () => {

        if (
            detectionBusy ||
            video.readyState !== 4 ||
            isProcessing ||
            isCheckedOut ||
            isVerified
        ) {
            return;
        }

        detectionBusy = true;

        try {

            const detection = await faceapi
                .detectSingleFace(video, options)
                .withFaceLandmarks()
                .withFaceDescriptor();

            ctx.clearRect(
                0,
                0,
                overlay.width,
                overlay.height
            );

            // Wajah tidak ditemukan
            if (!detection) {

                currentDescriptor = null;

                if (
                    Date.now() - lastFaceDetectedAt >
                    FACE_LOST_TOLERANCE
                ) {

                    resetHeadCalibration();

                    updateStatus(
                        'Wajah tidak terdeteksi. Posisikan kembali wajah di kamera.',
                        'waiting'
                    );

                } else {

                    updateStatus(
                        'Wajah sementara tidak terlihat. Posisikan kembali.',
                        'processing'
                    );
                }

                return;
            }

            lastFaceDetectedAt = Date.now();

            // Menyimpan descriptor wajah
            currentDescriptor = Array.from(
                detection.descriptor
            );

            const resized = faceapi.resizeResults(
                detection,
                displaySize
            );

            drawFaceFrame(
                ctx,
                resized,
                overlay
            );

            // Mengambil posisi kepala
            const position = getHeadPosition(
                detection.landmarks
            );

            if (position === null) {

                updateStatus(
                    'Posisikan wajah dengan jelas di depan kamera.',
                    'waiting'
                );

                return;
            }

            // Memeriksa gerakan kepala
            const completed = updateHeadMovement(position);

            // Verifikasi setelah gerakan selesai
            if (completed && !verificationBusy) {

                await autoVerify();
            }

        } catch (err) {

            console.error('Deteksi wajah gagal:', err);

        } finally {

            detectionBusy = false;
        }

    }, 150);
}

// ==========================================
// VERIFIKASI WAJAH KE SERVER
// ==========================================

async function autoVerify() {

    if (
        verificationBusy ||
        isVerified ||
        !currentDescriptor
    ) {
        return;
    }

    verificationBusy = true;

    updateStatus(
        'Memverifikasi identitas wajah...',
        'processing'
    );

    try {

        const response = await fetch(VERIFY_URL, {
            method: 'POST',
            credentials: 'same-origin',

            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },

            body: JSON.stringify({
                descriptor: currentDescriptor
            })
        });

        const text = await response.text();

        let data = {};

        try {
            data = JSON.parse(text);
        } catch (e) {
            throw new Error('Respons server tidak valid.');
        }

        if (response.ok && data.valid) {

            isVerified = true;

            updateStatus(
                'Wajah berhasil diverifikasi. Anda dapat melakukan Presensi.',
                'success'
            );

            if (!isCheckedIn && !isCheckedOut) {

                checkInBtn.disabled = false;
                checkOutBtn.disabled = true;

            } else if (isCheckedIn && !isCheckedOut) {

                checkInBtn.disabled = true;
                checkOutBtn.disabled = false;
            }

        } else {

            resetHeadCalibration();

            updateStatus(
                data.message ||
                'Wajah tidak dikenali. Silakan ulangi verifikasi.',
                'error'
            );
        }

    } catch (err) {

        console.error('Verifikasi gagal:', err);

        resetHeadCalibration();

        updateStatus(
            'Verifikasi gagal. Silakan coba kembali.',
            'error'
        );

    } finally {

        verificationBusy = false;
    }
}

// ==========================================
// PROSES CHECK-IN DAN CHECK-OUT
// ==========================================

async function sendAttendance(action) {

    if (
        isProcessing ||
        !isVerified ||
        !currentDescriptor ||
        !currentLocation
    ) {
        return;
    }

    if (action === 'in' && (isCheckedIn || isCheckedOut)) {
        return;
    }

    if (action === 'out' && (!isCheckedIn || isCheckedOut)) {
        return;
    }

    isProcessing = true;

    checkInBtn.disabled = true;
    checkOutBtn.disabled = true;

    // Memastikan kamera siap
    if (!video.videoWidth || !video.videoHeight) {

        updateStatus(
            'Kamera belum siap. Silakan coba kembali.',
            'error'
        );

        isProcessing = false;

        checkInBtn.disabled = !(isVerified && !isCheckedIn && !isCheckedOut);

        checkOutBtn.disabled = !(isVerified && isCheckedIn && !isCheckedOut);

        return;
    }

    // Mengambil foto dari kamera
    canvas.width = video.videoWidth;
    canvas.height = video.videoHeight;

    const ctx = canvas.getContext('2d');

    ctx.translate(canvas.width, 0);
    ctx.scale(-1, 1);

    ctx.drawImage(
        video,
        0,
        0,
        canvas.width,
        canvas.height
    );

    const photoData = canvas.toDataURL(
        'image/jpeg',
        0.7
    );

    const url = action === 'in'
        ? CHECKIN_URL
        : CHECKOUT_URL;

    try {

        const response = await fetch(url, {
            method: 'POST',
            credentials: 'same-origin',

            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },

            body: JSON.stringify({

                latitude: currentLocation.latitude,
                longitude: currentLocation.longitude,

                descriptor: currentDescriptor,
                photo: photoData
            })
        });

        const text = await response.text();

        let data = {};

        try {

            data = JSON.parse(text);

        } catch (e) {

            throw new Error(
                'Respons server tidak valid: ' +
                text.substring(0, 100)
            );
        }




        if (response.ok) {

            if (action === 'in') {

                window.showToast(
                    data.message || 'Check-In berhasil!',
                    'success'
                );

                isCheckedIn = true;
                isVerified = false;

                resetHeadCalibration();

                updateStatus(
                    'Check-In berhasil. Lakukan verifikasi gerakan kepala untuk Check-Out.',
                    'success'
                );

                checkInBtn.disabled = true;
                checkOutBtn.disabled = true;

                isProcessing = false;

            } else {

                isCheckedOut = true;

                // Simpan notifikasi sebelum pindah ke dashboard.
                try {
                    sessionStorage.setItem(
                        'appToastAfterRedirect',
                        JSON.stringify({
                            message: data.message || 'Check-Out berhasil!',
                            type: 'success'
                        })
                    );
                } catch (storageError) {
                    console.error(
                        'Gagal menyimpan notifikasi:',
                        storageError
                    );
                }

                window.location.href =
                    '{{ route("pegawai.dashboard") }}';
            }

        } else {

            throw new Error(
                data.message || 'Gagal memproses Presensi.'
            );
        }


    } catch (error) {

        console.error('Presensi gagal:', error);

        window.showToast(error.message, 'error');

        isProcessing = false;

        checkInBtn.disabled = !(!isCheckedIn && !isCheckedOut);

        checkOutBtn.disabled = !(isCheckedIn && !isCheckedOut);
    }
}

// ==========================================
// MENGAMBIL LOKASI GPS
// ==========================================

async function getCurrentLocation() {

    if (!navigator.geolocation) {

        updateStatus(
            'Browser tidak mendukung lokasi.',
            'error'
        );

        return false;
    }

    return new Promise((resolve) => {

        navigator.geolocation.getCurrentPosition(

            (position) => {

                currentLocation = {
                    latitude: position.coords.latitude,
                    longitude: position.coords.longitude
                };

                locationDiv.innerText =
                    'Lokasi berhasil diperoleh.';

                resolve(true);
            },

            (error) => {

                console.error('Lokasi gagal:', error);

                currentLocation = null;

                locationDiv.innerText =
                    'Lokasi tidak tersedia.';

                updateStatus(
                    'Izinkan akses lokasi untuk melakukan Presensi.',
                    'error'
                );

                resolve(false);
            },

            {
                enableHighAccuracy: true,
                timeout: 15000,
                maximumAge: 0
            }
        );
    });
}

// ==========================================
// EVENT TOMBOL Presensi
// ==========================================

checkInBtn.addEventListener('click', () => {
    sendAttendance('in');
});

checkOutBtn.addEventListener('click', () => {
    sendAttendance('out');
});

// ==========================================
// INISIALISASI SISTEM
// ==========================================

async function initializeAttendance() {

    checkInBtn.disabled = true;
    checkOutBtn.disabled = true;

    // 1. Memastikan lokasi tersedia
    const locationReady = await getCurrentLocation();

    if (!locationReady) {
        return;
    }

    // 2. Memuat model deteksi wajah
    updateStatus(
        'Memuat model deteksi wajah...',
        'processing'
    );

    const modelsLoaded = await loadModels();

    if (!modelsLoaded) {
        return;
    }

    // 3. Mengaktifkan kamera
    const cameraReady = await startCamera();

    if (!cameraReady) {
        return;
    }

    // 4. Memulai deteksi wajah
    startRealTimeDetection();
}

// Jalankan sistem
initializeAttendance();

</script>
                    @endif

                </div>
            </div>
        </div>
    </div>
</div>
@endsection
