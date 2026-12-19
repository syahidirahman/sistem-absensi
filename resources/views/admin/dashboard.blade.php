@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<style>
    /* === CUSTOM THEME BAWASLU === */
    :root {
        --navy: #1b2636;
        --maroon: #8d1117;
        --gold: #b98212;
        --emerald: #0f763f;
        --orange: #f4511e;
        --bg-light: #f8f9fa;
    }

    /* Kartu Statistik Modern */
    .stat-card {
        border: none;
        border-radius: 15px;
        color: white;
        position: relative;
        overflow: hidden;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
    }
    
    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.15);
    }

    /* Variasi Warna Kartu */
    .card-total { background: linear-gradient(135deg, #1b2636 0%, #2c3e50 100%); }
    .card-hadir { background: linear-gradient(135deg, #0f763f 0%, #1e9e58 100%); }
    .card-telat { background: linear-gradient(135deg, #b98212 0%, #d49a26 100%); }
    .card-alpha { background: linear-gradient(135deg, #8d1117 0%, #b9181f 100%); }

    /* Ikon Transparan di Background */
    .stat-icon-bg {
        position: absolute;
        right: -10px;
        bottom: -20px;
        font-size: 8rem;
        opacity: 0.15;
        transform: rotate(-15deg);
        pointer-events: none;
    }

    .stat-card .card-body {
        position: relative;
        z-index: 1;
        padding: 1.5rem;
    }

    .stat-title {
        font-size: 0.9rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        opacity: 0.8;
        font-weight: 600;
        margin-bottom: 10px;
    }

    .stat-value {
        font-size: 2.8rem;
        font-weight: 800;
        margin-bottom: 0;
        line-height: 1;
    }

    /* Banner Selamat Datang */
    .welcome-banner {
        background: white;
        border-radius: 15px;
        border-left: 6px solid var(--maroon);
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        padding: 25px 30px;
    }

    /* Section Bawah */
    .card-section {
        border: none;
        border-radius: 15px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        background: white;
        height: 100%;
    }
    
    .card-section .card-header {
        background: transparent;
        border-bottom: 2px solid #f1f3f5;
        padding: 20px 25px;
        font-weight: 700;
        color: var(--navy);
    }
</style>

<!-- BANNER SELAMAT DATANG -->
<div class="row mb-4">
    <div class="col-12">
        <div class="welcome-banner d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <h3 class="fw-bold mb-1" style="color: var(--navy);">Selamat Datang, {{ auth()->user()->name }}! 👋</h3>
                <p class="text-muted mb-0">
                    <i class="bi bi-calendar3 me-1"></i> {{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }} 
                    &nbsp;|&nbsp; 
                    <i class="bi bi-clock me-1"></i> Sistem Monitoring Presensi Bawaslu
                </p>
            </div>
            <div>
                <a href="{{ route('admin.absensi.index') }}" class="btn btn-outline-danger fw-bold" style="border-radius: 8px;">
                    <i class="bi bi-eye"></i> Lihat Data Presensi
                </a>
            </div>
        </div>
    </div>
</div>

<!-- KARTU STATISTIK -->
<div class="row g-4 mb-4">
    <!-- Total Pegawai -->
    <div class="col-md-3">
        <div class="card stat-card card-total">
            <div class="card-body">
                <div class="stat-title">Total Pegawai</div>
                <h2 class="stat-value">{{ $totalPegawai ?? 0 }}</h2>
            </div>
            <i class="bi bi-people-fill stat-icon-bg"></i>
        </div>
    </div>
    
    <!-- Hadir Hari Ini -->
    <div class="col-md-3">
        <div class="card stat-card card-hadir">
            <div class="card-body">
                <div class="stat-title">Hadir Hari Ini</div>
                <h2 class="stat-value">{{ $totalHadir ?? 0 }}</h2>
            </div>
            <i class="bi bi-person-check-fill stat-icon-bg"></i>
        </div>
    </div>
    
    <!-- Terlambat -->
    <div class="col-md-3">
        <div class="card stat-card card-telat">
            <div class="card-body">
                <div class="stat-title">Terlambat</div>
                <h2 class="stat-value">{{ $totalTerlambat ?? 0 }}</h2>
            </div>
            <i class="bi bi-clock-history stat-icon-bg"></i>
        </div>
    </div>
    
    <!-- Alpha -->
    <div class="col-md-3">
        <div class="card stat-card card-alpha">
            <div class="card-body">
                <div class="stat-title">Alpha</div>
                <h2 class="stat-value">{{ $totalAlpha ?? 0 }}</h2>
            </div>
            <i class="bi bi-person-x-fill stat-icon-bg"></i>
        </div>
    </div>
</div>

<!-- SECTION BAWAH (MENGISI RUANG KOSONG) -->
<div class="row g-4">
    <!-- Info Pengaturan -->
    <div class="col-md-6">
        <div class="card card-section">
            <div class="card-header d-flex align-items-center">
                <i class="bi bi-gear-fill me-2 text-primary"></i> Pengaturan Sistem Saat Ini
            </div>
            <div class="card-body">
                <div class="d-flex justify-content-between border-bottom py-2">
                    <span class="text-muted">Jam Masuk Kerja</span>
                    <span class="fw-bold text-dark">{{ $setting->jam_masuk ?? '08:00' }} WITA</span>
                </div>
                <div class="d-flex justify-content-between border-bottom py-2">
                    <span class="text-muted">Jam Pulang Kerja</span>
                    <span class="fw-bold text-dark">{{ $setting->jam_pulang ?? '16:00' }} WITA</span>
                </div>
                <div class="d-flex justify-content-between border-bottom py-2">
                    <span class="text-muted">Batas Toleransi Terlambat</span>
                    <span class="fw-bold text-dark">{{ $setting->toleransi_keterlambatan ?? '15' }} Menit</span>
                </div>
                <div class="d-flex justify-content-between py-2">
                    <span class="text-muted">Radius Maksimal Presensi</span>
                    <span class="fw-bold text-dark">{{ $setting->radius_default ?? '100' }} Meter</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Info Jadwal WFO/WFH -->
    <div class="col-md-6">
        <div class="card card-section">
            <div class="card-header d-flex align-items-center">
                <i class="bi bi-calendar-week-fill me-2 text-success"></i> Jadwal Kerja (WFO & WFH)
            </div>
            <div class="card-body">
                @php
                    $hariIndo = [
                        'monday' => 'Senin', 'tuesday' => 'Selasa', 'wednesday' => 'Rabu',
                        'thursday' => 'Kamis', 'friday' => 'Jumat', 'saturday' => 'Sabtu', 'sunday' => 'Minggu'
                    ];
                    $wfo = $setting->wfo_days ?? ['monday', 'wednesday', 'thursday'];
                    $wfh = $setting->wfh_days ?? ['tuesday', 'friday'];
                @endphp
                
                <div class="mb-3">
                    <span class="badge bg-primary mb-2 px-3 py-2" style="font-size: 13px;">WFO (Wajib di Kantor)</span>
                    <div class="d-flex flex-wrap gap-2">
                        @foreach($wfo as $day)
                            <span class="badge bg-light text-primary border border-primary px-3 py-2">{{ $hariIndo[$day] ?? $day }}</span>
                        @endforeach
                    </div>
                </div>
                
                <div>
                    <span class="badge bg-success mb-2 px-3 py-2" style="font-size: 13px;">WFH (Bisa dari Rumah)</span>
                    <div class="d-flex flex-wrap gap-2">
                        @foreach($wfh as $day)
                            <span class="badge bg-light text-success border border-success px-3 py-2">{{ $hariIndo[$day] ?? $day }}</span>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection