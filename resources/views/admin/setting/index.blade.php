@extends('layouts.admin')

@section('title', 'Pengaturan')

@section('content')
<!-- Tambahkan CSS Leaflet untuk Peta -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

<style>
    /* Styling Khusus Halaman Pengaturan */
    .card-header { background-color: #fff; border-bottom: 2px solid #f1f3f5; padding: 20px 25px; }
    .form-label { font-weight: 600; font-size: 14px; color: #333; margin-bottom: 6px; }
    .form-control, .form-select { border: 1px solid #ced4da; border-radius: 6px; padding: 10px 12px; font-size: 14px; color: #333; }
    .form-control:focus, .form-select:focus { border-color: #8d1117; box-shadow: 0 0 0 0.2rem rgba(141, 17, 23, 0.15); }
    .section-title {
        font-size: 15px; font-weight: 700; color: #1b2636; margin-top: 30px; margin-bottom: 15px;
        padding-bottom: 8px; border-bottom: 1px solid #e9ecef; display: flex; align-items: center;
    }
    .schedule-box { border: 1px solid #ced4da; border-radius: 6px; padding: 15px; height: 100%; }
    .schedule-box-title { font-size: 14px; font-weight: 700; margin-bottom: 12px; display: flex; align-items: center; }
    .form-check-label { font-size: 13px; cursor: pointer; }
    #map { height: 350px; width: 100%; border: 1px solid #ced4da; border-radius: 6px; z-index: 1; }
    .btn-maroon { background-color: #8d1117; color: white; font-weight: 600; padding: 12px 24px; border-radius: 6px; border: none; transition: 0.2s; }
    .btn-maroon:hover { background-color: #6b0c11; color: white; }
</style>

<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="card border-0 shadow-sm" style="border-radius: 8px;">
            <div class="card-header">
                <h5 class="mb-0 fw-bold" style="color: #1b2636;">
                    <i class="bi bi-gear-fill me-2"></i>Pengaturan Sistem
                </h5>
            </div>
            <div class="card-body p-4">
                @if(session('success'))
                    <div class="alert alert-success border-0 border-start border-4 border-success mb-4">
                        <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger border-0 border-start border-4 border-danger mb-4">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('admin.setting.update') }}" method="POST" id="formSetting">
                    @csrf
                    @method('PUT')

                    <!-- ================= JAM KERJA ================= -->
                    <div class="section-title">
                        <i class="bi bi-clock me-2"></i> Waktu Operasional
                    </div>
                    
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label class="form-label">Jam Masuk Kerja</label>
                            <input type="time" name="jam_masuk" class="form-control @error('jam_masuk') is-invalid @enderror" 
                                   value="{{ old('jam_masuk', $setting->jam_masuk ? \Carbon\Carbon::parse($setting->jam_masuk)->format('H:i') : '08:00') }}" required>
                            @error('jam_masuk')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Jam Pulang Kerja</label>
                            <input type="time" name="jam_pulang" class="form-control @error('jam_pulang') is-invalid @enderror" 
                                   value="{{ old('jam_pulang', $setting->jam_pulang ? \Carbon\Carbon::parse($setting->jam_pulang)->format('H:i') : '16:00') }}" required>
                            @error('jam_pulang')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <!-- ================= TOLERANSI & RADIUS ================= -->
                    <div class="section-title">
                        <i class="bi bi-sliders me-2"></i> Batasan Presensi
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label class="form-label">Toleransi Keterlambatan (menit)</label>
                            <input type="number" name="toleransi_keterlambatan" class="form-control @error('toleransi_keterlambatan') is-invalid @enderror" 
                                   value="{{ old('toleransi_keterlambatan', $setting->toleransi_keterlambatan ?? 15) }}" min="0" max="120" required>
                            @error('toleransi_keterlambatan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Radius Default Kantor (meter)</label>
                            <input type="number" name="radius_default" id="radius_input" class="form-control @error('radius_default') is-invalid @enderror" 
                                   value="{{ old('radius_default', $setting->radius_default ?? 100) }}" min="10" max="100000" required>
                            @error('radius_default')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <!-- ================= JADWAL WFO/WFH ================= -->
                    <div class="section-title">
                        <i class="bi bi-calendar-week me-2"></i> Jadwal Kerja (WFO & WFH)
                    </div>
                    <p class="text-muted mb-3" style="font-size: 13px;">Pilih hari untuk masing-masing jadwal. (Sistem akan mengunci otomatis jika Anda memilih hari yang sama).</p>

                    <div class="row mb-4">
                        <!-- WFO -->
                        <div class="col-md-6">
                            <div class="schedule-box bg-white">
                                <div class="schedule-box-title text-primary">
                                    <i class="bi bi-building me-2"></i> WFO (Wajib di Kantor)
                                </div>
                                <div class="d-flex flex-wrap gap-3">
                                    @foreach(['monday'=>'Senin', 'tuesday'=>'Selasa', 'wednesday'=>'Rabu', 'thursday'=>'Kamis', 'friday'=>'Jumat'] as $eng => $indo)
                                        <div class="form-check">
                                            <input class="form-check-input wfo-checkbox" type="checkbox" name="wfo_days[]" value="{{ $eng }}" id="wfo_{{ $eng }}"
                                                {{ in_array($eng, old('wfo_days', $setting->wfo_days ?? ['monday', 'wednesday', 'thursday'])) ? 'checked' : '' }}>
                                            <label class="form-check-label" for="wfo_{{ $eng }}">{{ $indo }}</label>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <!-- WFH -->
                        <div class="col-md-6">
                            <div class="schedule-box bg-white">
                                <div class="schedule-box-title text-success">
                                    <i class="bi bi-house-door me-2"></i> WFH (Bisa dari Rumah)
                                </div>
                                <div class="d-flex flex-wrap gap-3">
                                    @foreach(['monday'=>'Senin', 'tuesday'=>'Selasa', 'wednesday'=>'Rabu', 'thursday'=>'Kamis', 'friday'=>'Jumat'] as $eng => $indo)
                                        <div class="form-check">
                                            <input class="form-check-input wfh-checkbox" type="checkbox" name="wfh_days[]" value="{{ $eng }}" id="wfh_{{ $eng }}"
                                                {{ in_array($eng, old('wfh_days', $setting->wfh_days ?? ['tuesday', 'friday'])) ? 'checked' : '' }}>
                                            <label class="form-check-label" for="wfh_{{ $eng }}">{{ $indo }}</label>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- ================= LOKASI KANTOR ================= -->
                    <div class="section-title">
                        <i class="bi bi-geo-alt me-2"></i> Lokasi Kantor
                    </div>
                    <p class="text-muted mb-3" style="font-size: 13px;">Silakan geser Pin (ikon merah) pada peta di bawah ini untuk mengatur titik koordinat kantor yang akurat.</p>
                    
                    <!-- Hidden Inputs -->
                    <input type="hidden" name="office_latitude" id="office_latitude" value="{{ old('office_latitude', $setting->office_latitude ?? '-3.3282') }}">
                    <input type="hidden" name="office_longitude" id="office_longitude" value="{{ old('office_longitude', $setting->office_longitude ?? '114.587919') }}">

                    <!-- Peta -->
                    <div id="map" class="mb-4 shadow-sm"></div>

                    <!-- Tombol Simpan -->
                    <div class="d-flex justify-content-end border-top pt-4 mt-2">
                        <button type="submit" class="btn btn-maroon px-5">
                            <i class="bi bi-save me-1"></i> Simpan Pengaturan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Tambahkan JS Leaflet untuk Peta -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        
        // === 1. SCRIPT PETA LEAFLET ===
        var lat = document.getElementById('office_latitude').value || -3.3282;
        var lng = document.getElementById('office_longitude').value || 114.587919;
        var radiusInput = document.getElementById('radius_input');
        var initialRadius = parseInt(radiusInput.value) || 100;

        var map = L.map('map').setView([lat, lng], 16); 
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '© OpenStreetMap contributors'
        }).addTo(map);

        var marker = L.marker([lat, lng], { draggable: true }).addTo(map);
        var radiusCircle = L.circle([lat, lng], {
            color: '#8d1117', fillColor: '#8d1117', fillOpacity: 0.15, radius: initialRadius
        }).addTo(map);

        marker.on('dragend', function (e) {
            var position = marker.getLatLng();
            document.getElementById('office_latitude').value = position.lat.toFixed(8);
            document.getElementById('office_longitude').value = position.lng.toFixed(8);
            radiusCircle.setLatLng(position);
        });

        map.on('click', function(e) {
            marker.setLatLng(e.latlng);
            document.getElementById('office_latitude').value = e.latlng.lat.toFixed(8);
            document.getElementById('office_longitude').value = e.latlng.lng.toFixed(8);
            radiusCircle.setLatLng(e.latlng);
        });

        radiusInput.addEventListener('input', function() {
            radiusCircle.setRadius(parseInt(this.value) || 0);
        });

        // === 2. SCRIPT KUNCI OTOMATIS WFO & WFH ===
        const wfoCheckboxes = document.querySelectorAll('.wfo-checkbox');
        const wfhCheckboxes = document.querySelectorAll('.wfh-checkbox');

        // Jika WFO dicentang, matikan WFH di hari yang sama
        wfoCheckboxes.forEach(function(wfoBox) {
            wfoBox.addEventListener('change', function() {
                if (this.checked) {
                    const dayValue = this.value;
                    const matchingWfh = document.querySelector(`.wfh-checkbox[value="${dayValue}"]`);
                    if (matchingWfh) {
                        matchingWfh.checked = false; // Matikan WFH
                    }
                }
            });
        });

        // Jika WFH dicentang, matikan WFO di hari yang sama
        wfhCheckboxes.forEach(function(wfhBox) {
            wfhBox.addEventListener('change', function() {
                if (this.checked) {
                    const dayValue = this.value;
                    const matchingWfo = document.querySelector(`.wfo-checkbox[value="${dayValue}"]`);
                    if (matchingWfo) {
                        matchingWfo.checked = false; // Matikan WFO
                    }
                }
            });
        });

    });
</script>
@endsection