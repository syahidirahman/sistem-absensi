@extends('layouts.admin')

@section('title', 'Detail Presensi')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="card border-0 shadow-sm" style="border-radius: 8px;">
            <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold" style="color: #1b2636;">
                    <i class="bi bi-file-earmark-text me-2"></i>Detail Presensi
                </h5>
                <span class="badge bg-secondary">{{ $attendance->check_in_time ? $attendance->check_in_time->format('d F Y') : '-' }}</span>
            </div>
            
            <div class="card-body p-4">
                <div class="row g-4">
                    
                    <!-- KOLOM KIRI: Detail Data -->
                    <div class="col-md-6">
                        <h6 class="fw-bold border-bottom pb-2 mb-3 text-secondary">Informasi Kehadiran</h6>
                        
                        <table class="table table-sm table-borderless">
                            <tbody>
                                <tr>
                                    <th width="120" class="text-muted">Nama Pegawai</th>
                                    <td class="fw-semibold text-dark">{{ $attendance->user->name ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th class="text-muted">NIP</th>
                                    <td>{{ $attendance->user->nip ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th class="text-muted">Waktu Check-In</th>
                                    <td>
                                        @if($attendance->check_in_time)
                                            <span class="text-success fw-bold">{{ $attendance->check_in_time->format('H:i:s') }}</span> WITA
                                        @else
                                            -
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th class="text-muted">Waktu Check-Out</th>
                                    <td>
                                        @if($attendance->check_out_time)
                                            <span class="text-danger fw-bold">{{ $attendance->check_out_time->format('H:i:s') }}</span> WITA
                                        @else
                                            <span class="text-muted">Belum Check-Out</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th class="text-muted">Status Wajah</th>
                                    <td>
                                        @if($attendance->face_verified)
                                            <span class="badge bg-success"><i class="bi bi-check-circle-fill me-1"></i> Terverifikasi</span>
                                        @else
                                            <span class="badge bg-danger">Tidak Terverifikasi</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th class="text-muted">Koordinat GPS</th>
                                    <td>
                                        <a href="https://maps.google.com/?q={{ $attendance->latitude }},{{ $attendance->longitude }}" target="_blank" rel="noopener" class="text-decoration-none">
                                            <i class="bi bi-geo-alt-fill text-danger me-1"></i> 
                                            {{ $attendance->latitude }}, {{ $attendance->longitude }}
                                        </a>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <!-- KOLOM KANAN: Foto Bukti -->
                    <div class="col-md-6">
                        <h6 class="fw-bold border-bottom pb-2 mb-3 text-secondary">Foto Bukti Kehadiran</h6>
                        
                        <div class="row g-3">
                            <!-- Foto In -->
                            <div class="col-6">
                                <div class="text-muted mb-1" style="font-size: 12px;">Check-In</div>
                                @if($attendance->photo_in)
                                    <a href="{{ asset('storage/' . $attendance->photo_in) }}" target="_blank" rel="noopener" aria-label="Buka foto check-in ukuran penuh">
                                        <img src="{{ asset('storage/' . $attendance->photo_in) }}" 
                                             alt="Foto check-in {{ $attendance->user->name ?? '' }}"
                                             class="img-fluid border rounded" 
                                             style="width: 100%; height: 150px; object-fit: cover;">
                                    </a>
                                @else
                                    <div class="border rounded d-flex align-items-center justify-content-center text-muted bg-light" style="height: 150px; font-size: 12px;">
                                        Tidak ada foto
                                    </div>
                                @endif
                            </div>

                            <!-- Foto Out -->
                            <div class="col-6">
                                <div class="text-muted mb-1" style="font-size: 12px;">Check-Out</div>
                                @if($attendance->photo_out)
                                    <a href="{{ asset('storage/' . $attendance->photo_out) }}" target="_blank" rel="noopener" aria-label="Buka foto check-out ukuran penuh">
                                        <img src="{{ asset('storage/' . $attendance->photo_out) }}" 
                                             alt="Foto check-out {{ $attendance->user->name ?? '' }}"
                                             class="img-fluid border rounded" 
                                             style="width: 100%; height: 150px; object-fit: cover;">
                                    </a>
                                @else
                                    <div class="border rounded d-flex align-items-center justify-content-center text-muted bg-light" style="height: 150px; font-size: 12px;">
                                        Tidak ada foto
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                </div>
                
                <hr class="my-4">
                
                <!-- Tombol Navigasi Bawah -->
                <div class="d-flex justify-content-start">
                    <a href="{{ route('admin.absensi.index') }}" class="btn btn-secondary px-4 fw-semibold">
                        <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar
                    </a>
                </div>
                
            </div>
        </div>
    </div>
</div>
@endsection