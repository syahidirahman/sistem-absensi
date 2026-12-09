@extends('layouts.admin')

@section('title', 'Laporan Presensi')

@section('content')
<style>
    .card-header { background-color: #fff; border-bottom: 2px solid #f1f3f5; padding: 20px 25px; }
    .form-label { font-weight: 600; font-size: 14px; color: #333; margin-bottom: 6px; }
    .form-control, .form-select {
        border: 1px solid #ced4da; border-radius: 6px; padding: 10px 12px; font-size: 14px; color: #333;
    }
    .form-control:focus, .form-select:focus {
        border-color: #8d1117; box-shadow: 0 0 0 0.2rem rgba(141, 17, 23, 0.15);
    }
    .btn-pdf {
        background-color: #8d1117; color: white; font-weight: 600; padding: 10px 24px; border-radius: 6px; border: none; transition: 0.2s;
    }
    .btn-pdf:hover { background-color: #6b0c11; color: white; }
    .btn-excel {
        background-color: #198754; color: white; font-weight: 600; padding: 10px 24px; border-radius: 6px; border: none; transition: 0.2s;
    }
    .btn-excel:hover { background-color: #146c43; color: white; }
    .info-text {
        font-size: 13px; color: #6c757d; background-color: #f8f9fa; padding: 12px 15px;
        border-radius: 6px; border-left: 4px solid #1b2636; margin-bottom: 25px;
    }
    .btn-quick {
        font-size: 12px; font-weight: 600; color: #1b2636; border: 1px solid #1b2636; background: transparent;
        padding: 4px 10px; border-radius: 4px; transition: 0.2s;
    }
    .btn-quick:hover { background: #1b2636; color: #fff; }
</style>

<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="card border-0 shadow-sm" style="border-radius: 8px;">
            <div class="card-header">
                <h5 class="mb-0 fw-bold" style="color: #1b2636;">
                    <i class="bi bi-file-earmark-bar-graph me-2"></i>Export Laporan Presensi
                </h5>
            </div>
            
            <div class="card-body p-4">
                
                <div class="info-text">
                    <i class="bi bi-info-circle-fill me-1"></i> 
                    Silakan pilih rentang tanggal dan pegawai (opsional) untuk mengunduh rekapitulasi data Presensi.
                </div>

                <form action="{{ route('admin.laporan.pdf') }}" method="POST" id="formLaporan">
                    @csrf
                    
                    <!-- TOMBOL FILTER CEPAT -->
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <span class="text-muted fw-semibold" style="font-size: 13px;">Pilih Cepat:</span>
                        <button type="button" class="btn-quick" onclick="setDate(7)">7 Hari Terakhir</button>
                        <button type="button" class="btn-quick" onclick="setDate(30)">30 Hari Terakhir</button>
                        <button type="button" class="btn-quick" onclick="setThisMonth()">Bulan Ini</button>
                    </div>

                    <div class="row mb-4">
                        <!-- Tanggal Mulai -->
                        <div class="col-md-4">
                            <label class="form-label">Tanggal Mulai</label>
                            <input type="date" name="tanggal_mulai" id="tanggal_mulai" class="form-control" required>
                        </div>
                        
                        <!-- Tanggal Selesai -->
                        <div class="col-md-4">
                            <label class="form-label">Tanggal Selesai</label>
                            <input type="date" name="tanggal_selesai" id="tanggal_selesai" class="form-control" required>
                        </div>
                        
                        <!-- Pilih Pegawai -->
                        <div class="col-md-4">
                            <label class="form-label">Pilih Pegawai (Opsional)</label>
                            <select name="pegawai_id" class="form-select">
                                <option value="">Semua Pegawai</option>
                                @foreach($pegawai as $p)
                                    <option value="{{ $p->id }}">{{ $p->name }} ({{ $p->nip }})</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <hr class="my-4 text-muted">

                    <!-- Tombol Aksi -->
                    <div class="d-flex justify-content-end gap-3 flex-wrap">
                        <button type="submit" formaction="{{ route('admin.laporan.pdf') }}" class="btn btn-pdf">
                            <i class="bi bi-filetype-pdf me-2"></i> Unduh PDF
                        </button>
                        <button type="submit" formaction="{{ route('admin.laporan.excel') }}" class="btn btn-excel">
                            <i class="bi bi-file-earmark-excel me-2"></i> Unduh Excel
                        </button>
                    </div>
                </form>
                
            </div>
        </div>
    </div>
</div>

<script>
    // Fungsi pembantu untuk memformat tanggal ke YYYY-MM-DD (Waktu Lokal)
    function formatDateLocal(date) {
        const year = date.getFullYear();
        const month = String(date.getMonth() + 1).padStart(2, '0');
        const day = String(date.getDate()).padStart(2, '0');
        return `${year}-${month}-${day}`;
    }

    function setDate(days) {
        const today = new Date();
        const pastDate = new Date();
        pastDate.setDate(today.getDate() - days + 1); 

        document.getElementById('tanggal_selesai').value = formatDateLocal(today);
        document.getElementById('tanggal_mulai').value = formatDateLocal(pastDate);
    }

    function setThisMonth() {
        const today = new Date();
        const firstDay = new Date(today.getFullYear(), today.getMonth(), 1);

        document.getElementById('tanggal_selesai').value = formatDateLocal(today);
        document.getElementById('tanggal_mulai').value = formatDateLocal(firstDay);
    }
</script>
@endsection