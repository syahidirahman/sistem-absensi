@extends('layouts.admin')

@section('title', 'Registrasi Wajah')

@section('content')
<style>
    /* Styling Khusus Halaman Registrasi Wajah */
    .card-header {
        background-color: #fff;
        border-bottom: 2px solid #f1f3f5;
        padding: 20px 25px;
    }

    .video-wrapper {
        position: relative;
        display: inline-block;
        width: 100%;
        max-width: 480px;
        border: 2px solid #dee2e6;
        border-radius: 8px;
        overflow: hidden;
        background-color: #000;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }

    video {
        width: 100%;
        display: block;
        transform: scaleX(-1); /* Efek cermin */
    }

    #overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        transform: scaleX(-1);
    }

    .status-box {
        background-color: #f8f9fa;
        border: 1px solid #dee2e6;
        border-radius: 6px;
        padding: 12px;
        font-weight: 600;
        font-size: 14px;
        color: #495057;
    }

    .btn-maroon {
        background-color: #8d1117;
        color: white;
        font-weight: 600;
        padding: 10px 24px;
        border-radius: 6px;
        border: none;
    }

    .btn-maroon:hover:not(:disabled) {
        background-color: #6b0c11;
        color: white;
    }

    .btn-maroon:disabled {
        background-color: #e9ecef;
        color: #adb5bd;
        cursor: not-allowed;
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
    <div class="col-md-8 col-lg-6">
        <div class="card border-0 shadow-sm" style="border-radius: 8px;">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold" style="color: #1b2636;">
                    <i class="bi bi-person-badge me-2"></i>Registrasi Wajah
                </h5>
                <span class="badge bg-secondary">{{ $pegawai->name }}</span>
            </div>
            
            <div class="card-body text-center p-4">
                
                @if($hasFace)
                    <!-- TAMPILAN JIKA WAJAH SUDAH TERDAFTAR -->
                    <div class="alert alert-success border-0 border-start border-4 border-success mb-4 text-start">
                        <i class="bi bi-check-circle-fill me-2"></i> Data wajah berhasil terdaftar di sistem.
                    </div>
                    
                    <div class="mb-4">
                        @if($pegawai->faceEmbedding->photo_path)
                            <img src="{{ asset('storage/' . $pegawai->faceEmbedding->photo_path) }}" 
                                 alt="Foto Wajah {{ $pegawai->name }}" 
                                 class="img-fluid border rounded" 
                                 style="max-width: 300px; max-height: 300px; object-fit: cover;">
                        @else
                            <div class="alert alert-warning">File foto wajah tidak ditemukan di storage.</div>
                        @endif
                    </div>

                    <hr>
                    
                    <form action="{{ route('admin.pegawai.face.destroy', $pegawai->id) }}" method="POST" class="mt-4">
                        @csrf @method('DELETE')
                        <p class="text-muted small mb-3">Ingin mengganti wajah? Hapus data lama lalu registrasi ulang.</p>
                        <button type="submit" class="btn btn-outline-danger fw-bold px-4" onclick="return confirm('Hapus data wajah ini? Pegawai harus melakukan registrasi ulang.')">
                            <i class="bi bi-trash me-1"></i> Hapus Data Wajah
                        </button>
                    </form>

                @else
                    <!-- TAMPILAN JIKA BELUM ADA WAJAH -->
                    <div class="alert alert-warning border-0 border-start border-4 border-warning mb-4 text-start">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i> Wajah belum terdaftar. Posisikan wajah dengan jelas di depan kamera.
                    </div>

                    <div class="video-wrapper mb-3">
                        <video id="video" autoplay muted></video>
                        <canvas id="overlay"></canvas>
                    </div>
                    
                    <canvas id="canvas" style="display:none;"></canvas>
                    
                    <div id="status" class="status-box mb-4">
                        ⏳ Menyiapkan kamera...
                    </div>

                    <button id="captureBtn" class="btn btn-maroon w-100" disabled>
                        <i class="bi bi-camera-fill me-2"></i> Ambil Foto & Daftarkan
                    </button>
                @endif

                <div class="mt-4 pt-3 border-top">
                    <a href="{{ route('admin.pegawai.index') }}" class="btn btn-kembali w-100">
                        <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Pegawai
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

@if(!$hasFace)
<script src="https://cdn.jsdelivr.net/npm/face-api.js@0.22.2/dist/face-api.min.js"></script>
<script>
    const video = document.getElementById('video');
    const canvas = document.getElementById('canvas');
    const overlay = document.getElementById('overlay');
    const statusDiv = document.getElementById('status');
    const captureBtn = document.getElementById('captureBtn');

    let photoData = null;
    let isDetecting = false;

    // 1. Mulai Kamera
    async function startCamera() {
        try {
            const stream = await navigator.mediaDevices.getUserMedia({ 
                video: { facingMode: 'user', width: { ideal: 640 }, height: { ideal: 480 } } 
            });
            video.srcObject = stream;
        } catch (err) {
            statusDiv.innerHTML = `<span class="text-danger"><i class="bi bi-x-circle-fill me-1"></i> Gagal akses kamera: ${err.message}</span>`;
        }
    }
    startCamera();

    // 2. Load Model Face-API
    async function loadModels() {
        try {
            const MODEL_URL = 'https://raw.githubusercontent.com/justadudewhohacks/face-api.js/master/weights/';
            await faceapi.nets.tinyFaceDetector.loadFromUri(MODEL_URL);
            await faceapi.nets.faceLandmark68Net.loadFromUri(MODEL_URL);
            await faceapi.nets.faceRecognitionNet.loadFromUri(MODEL_URL);
        } catch (err) {
            console.error('Gagal load model', err);
        }
    }
    
    // Mulai deteksi setelah model dan video siap
    Promise.all([loadModels(), new Promise(resolve => video.addEventListener('loadeddata', resolve))]).then(() => {
        startRealTimeDetection();
    });

    // 3. Deteksi Wajah Real-Time
    async function startRealTimeDetection() {
        if (isDetecting) return;
        isDetecting = true;

        const options = new faceapi.TinyFaceDetectorOptions({ inputSize: 512, scoreThreshold: 0.3 });
        const displaySize = { width: video.clientWidth, height: video.clientHeight };
        faceapi.matchDimensions(overlay, displaySize);

        setInterval(async () => {
            const detection = await faceapi.detectSingleFace(video, options).withFaceLandmarks();
            const ctx = overlay.getContext('2d');
            ctx.clearRect(0, 0, overlay.width, overlay.height);

            if (detection) {
                // Wajah terdeteksi
                statusDiv.innerHTML = `<span class="text-success"><i class="bi bi-check-circle-fill me-1"></i> Wajah terdeteksi. Siap mengambil foto.</span>`;
                captureBtn.disabled = false;

                // Gambar kotak deteksi
                const resizedDetections = faceapi.resizeResults(detection, displaySize);
                faceapi.draw.drawDetections(overlay, resizedDetections);
            } else {
                // Wajah tidak terdeteksi
                statusDiv.innerHTML = `⏳ Menunggu wajah terdeteksi... Pastikan pencahayaan cukup.`;
                captureBtn.disabled = true;
            }
        }, 300); // Cek setiap 0.3 detik
    }

    // 4. Proses Ambil Foto & Simpan
    captureBtn.addEventListener('click', async () => {
        if (video.readyState !== 4) {
            alert('Kamera belum siap');
            return;
        }

        captureBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Memproses...';
        captureBtn.disabled = true;

        try {
            const options = new faceapi.TinyFaceDetectorOptions({ inputSize: 512, scoreThreshold: 0.3 });
            
            const detection = await faceapi.detectSingleFace(video, options)
                .withFaceLandmarks()
                .withFaceDescriptor();

            if (!detection) {
                alert('❌ Gagal mengambil data. Pastikan wajah terlihat jelas.');
                captureBtn.innerHTML = '<i class="bi bi-camera-fill me-2"></i> Ambil Foto & Daftarkan';
                captureBtn.disabled = false;
                return;
            }

            const descriptor = Array.from(detection.descriptor);

            // Gambar ke canvas (balikkan karena video di-mirror)
            canvas.width = video.videoWidth;
            canvas.height = video.videoHeight;
            const ctx = canvas.getContext('2d');
            ctx.translate(canvas.width, 0);
            ctx.scale(-1, 1);
            ctx.drawImage(video, 0, 0, canvas.width, canvas.height);
            
            photoData = canvas.toDataURL('image/png');

            // Kirim ke server
            const response = await fetch('{{ route("admin.pegawai.face.store", $pegawai->id) }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    descriptor: descriptor,
                    photo: photoData
                })
            });

            const data = await response.json();

            if (response.ok) {
                alert('✅ ' + data.message);
                location.reload();
            } else {
                alert('❌ Error: ' + (data.error || 'Gagal menyimpan data'));
                captureBtn.innerHTML = '<i class="bi bi-camera-fill me-2"></i> Ambil Foto & Daftarkan';
                captureBtn.disabled = false;
            }
        } catch (err) {
            alert('Error: ' + err.message);
            captureBtn.innerHTML = '<i class="bi bi-camera-fill me-2"></i> Ambil Foto & Daftarkan';
            captureBtn.disabled = false;
        }
    });
</script>
@endif
@endsection