@extends('layouts.admin')

@section('title', 'Laporan Absensi')

@section('content')
<style>
    /* Styling Khusus Halaman Laporan */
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

    .btn-pdf {
        background-color: #8d1117; /* Maroon */
        color: white;
        font-weight: 600;
        padding: 10px 24px;
        border-radius: 6px;
        border: none;
        transition: 0.2s;
    }
    .btn-pdf:hover {
        background-color: #6b0c11;
        color: white;
    }

    .btn-excel {
        background-color: #198754; /* Hijau Tua */
        color: white;
        font-weight: 600;
        padding: 10px 24px;
        border-radius: 6px;
        border: none;
        transition: 0.2s;
    }
    .btn-excel:hover {
        background-color: #146c43;
        color: white;
    }

    .info-text {
        font-size: 13px;
        color: #6c757d;
        background-color: #f8f9fa;
        padding: 12px 15px;
        border-radius: 6px;
        border-left: 4px solid #1b2636; /* Navy accent */
        margin-bottom: 25px;
    }
</style>

<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="card border-0 shadow-sm" style="border-radius: 8px;">
            <div class="card-header">
                <h5 class="mb-0 fw-bold" style="color: #1b2636;">
                    <i class="bi bi-file-earmark-bar-graph me-2"></i>Export Laporan Absensi
                </h5>
            </div>
            
            <div class="card-body p-4">
                
                <div class="info-text">
                    <i class="bi bi-info-circle-fill me-1"></i> 
                    Silakan pilih rentang tanggal dan pegawai (opsional) untuk mengunduh rekapitulasi data absensi.
                </div>

                <form action="{{ route('admin.laporan.pdf') }}" method="POST" id="formLaporan">
                    @csrf
                    
                    <div class="row mb-4">
                        <!-- Tanggal Mulai -->
                        <div class="col-md-4">
                            <label class="form-label">Tanggal Mulai</label>
                            <input type="date" name="tanggal_mulai" class="form-control" required>
                        </div>
                        
                        <!-- Tanggal Selesai -->
                        <div class="col-md-4">
                            <label class="form-label">Tanggal Selesai</label>
                            <input type="date" name="tanggal_selesai" class="form-control" required>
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

                    <!-- Garis Pemisah -->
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
@endsection