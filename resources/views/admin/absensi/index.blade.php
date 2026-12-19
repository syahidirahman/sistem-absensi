@extends('layouts.admin')

@section('title', 'Data Presensi')

@section('content')
<style>
    /* --- STYLING TABEL CLEAN ENTERPRISE --- */
    .table-responsive {
        border: 1px solid #e9ecef;
        border-radius: 6px;
    }

    .table-clean {
        margin-bottom: 0;
        font-size: 13.5px;
        vertical-align: middle;
        white-space: nowrap; /* Mencegah teks turun ke bawah */
    }

    .table-clean thead th {
        background-color: #1b2636; /* Navy solid */
        color: #ffffff;
        font-weight: 600;
        text-transform: uppercase;
        font-size: 12px;
        letter-spacing: 0.5px;
        padding: 12px 15px;
        border: none;
    }

    .table-clean tbody td {
        padding: 12px 15px;
        border-bottom: 1px solid #e9ecef;
        color: #333;
        border-top: none;
        border-left: none;
        border-right: none;
    }

    .table-clean tbody tr:hover {
        background-color: #f8f9fa;
    }

    .table-clean tbody tr:last-child td {
        border-bottom: none;
    }

    /* Foto Thumbnail */
    .photo-thumb {
        width: 40px;
        height: 40px;
        object-fit: cover;
        border-radius: 4px;
        border: 1px solid #ced4da;
        cursor: pointer;
        transition: transform 0.2s;
    }
    .photo-thumb:hover {
        transform: scale(1.15);
    }

    /* Badge Custom */
    .badge-soft-success { background: #d1e7dd; color: #0f5132; font-weight: 600; padding: 6px 10px;}
    .badge-soft-warning { background: #fff3cd; color: #664d03; font-weight: 600; padding: 6px 10px;}
    .badge-soft-danger { background: #f8d7da; color: #842029; font-weight: 600; padding: 6px 10px;}
    
    /* Form Filter */
    .filter-box {
        background: #f8f9fa;
        border: 1px solid #e9ecef;
        border-radius: 6px;
        padding: 15px 20px;
        margin-bottom: 20px;
    }
    
    .form-label-sm {
        font-size: 12px;
        font-weight: 600;
        color: #495057;
        margin-bottom: 4px;
    }

    .form-control-sm, .form-select-sm {
        font-size: 13px;
        padding: 6px 10px;
    }

    .btn-maroon {
        background-color: #8d1117;
        color: white;
        font-weight: 600;
        font-size: 13px;
        padding: 6px 16px;
        border: none;
    }
    .btn-maroon:hover {
        background-color: #6b0c11;
        color: white;
    }
</style>

<div class="card border-0 shadow-sm" style="border-radius: 8px;">
    <div class="card-header bg-white border-bottom py-3">
        <h5 class="mb-0 fw-bold" style="color: #1b2636;">
            <i class="bi bi-table me-2"></i>Data Presensi Pegawai
        </h5>
    </div>
    
    <div class="card-body p-4">
        
        <!-- ========== FORM FILTER ========== -->
        <form method="GET" action="{{ route('admin.absensi.index') }}">
            <div class="filter-box">
                <div class="row g-2 align-items-end">
                    <div class="col-md-3">
                        <label class="form-label-sm">Tanggal Mulai</label>
                        <input type="date" name="tanggal_mulai" class="form-control form-control-sm" 
                               value="{{ $request->tanggal_mulai ?? '' }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label-sm">Tanggal Selesai</label>
                        <input type="date" name="tanggal_selesai" class="form-control form-control-sm" 
                               value="{{ $request->tanggal_selesai ?? '' }}">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label-sm">Pegawai</label>
                        <select name="pegawai_id" class="form-select form-select-sm">
                            <option value="">Semua</option>
                            @foreach($pegawai as $p)
                                <option value="{{ $p->id }}" {{ $request->pegawai_id == $p->id ? 'selected' : '' }}>
                                    {{ $p->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label-sm">Status</label>
                        <select name="status" class="form-select form-select-sm">
                            <option value="">Semua</option>
                            <option value="hadir" {{ $request->status == 'hadir' ? 'selected' : '' }}>Hadir</option>
                            <option value="terlambat" {{ $request->status == 'terlambat' ? 'selected' : '' }}>Terlambat</option>
                            <option value="selesai" {{ $request->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
                            <option value="belum_checkout" {{ $request->status == 'belum_checkout' ? 'selected' : '' }}>Belum Check-Out</option>
                        </select>
                    </div>
                    <div class="col-md-2 d-flex gap-2">
                        <button type="submit" class="btn btn-maroon w-100">
                            <i class="bi bi-search me-1"></i> Cari
                        </button>
                        <a href="{{ route('admin.absensi.index') }}" class="btn btn-outline-secondary w-50" title="Reset">
                            <i class="bi bi-arrow-counterclockwise"></i>
                        </a>
                    </div>
                </div>
            </div>
        </form>

        <!-- ========== TABEL DATA ========== -->
        <div class="table-responsive">
            <table class="table table-clean table-hover">
                <thead>
                    <tr>
                        <th width="50" class="text-center">No</th>
                        <th>Pegawai</th>
                        <th>Tanggal</th>
                        <th>Check-In</th>
                        <th class="text-center">Foto In</th>
                        <th>Check-Out</th>
                        <th class="text-center">Foto Out</th>
                        <th>Status</th>
                        <th>Keterangan</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($attendances as $i => $a)
                    <tr>
                        <td class="text-center text-muted">{{ $attendances->firstItem() + $i }}</td>
                        <td class="fw-semibold">{{ $a->user->name ?? '-' }}</td>
                        <td>{{ $a->check_in_time ? $a->check_in_time->format('d-m-Y') : '-' }}</td>
                        <td>
                            @if($a->check_in_time)
                                <span class="text-success fw-semibold">{{ $a->check_in_time->format('H:i:s') }}</span>
                            @else
                                -
                            @endif
                        </td>
                        <td class="text-center">
                            @if($a->photo_in)
                                <a href="{{ asset('storage/' . $a->photo_in) }}" target="_blank" rel="noopener" aria-label="Lihat foto check-in {{ $a->user->name ?? '' }}">
                                    <img src="{{ asset('storage/' . $a->photo_in) }}" alt="Foto check-in {{ $a->user->name ?? '' }}" class="photo-thumb" width="40" height="40">
                                </a>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            @if($a->check_out_time)
                                <span class="text-danger fw-semibold">{{ $a->check_out_time->format('H:i:s') }}</span>
                            @else
                                -
                            @endif
                        </td>
                        <td class="text-center">
                            @if($a->photo_out)
                                <a href="{{ asset('storage/' . $a->photo_out) }}" target="_blank" rel="noopener" aria-label="Lihat foto check-out {{ $a->user->name ?? '' }}">
                                    <img src="{{ asset('storage/' . $a->photo_out) }}" alt="Foto check-out {{ $a->user->name ?? '' }}" class="photo-thumb" width="40" height="40">
                                </a>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            @if($a->check_out_time)
                                <span class="badge badge-soft-success">Selesai</span>
                            @elseif($a->check_in_time)
                                <span class="badge badge-soft-warning">Belum Check-Out</span>
                            @else
                                <span class="badge badge-soft-danger">Belum</span>
                            @endif
                        </td>
                        <td>
                            @if($a->check_in_time && $setting && $setting->jam_masuk)
                                @php $formatTelat = $a->formattedLateDuration($setting); @endphp
                                @if($formatTelat)
                                    <span class="badge badge-soft-danger">Terlambat {{ $formatTelat }}</span>
                                @else
                                    <span class="badge badge-soft-success">Tepat Waktu</span>
                                @endif
                            @else
                                -
                            @endif
                        </td>
                        <td class="text-center">
                            <a href="{{ route('admin.absensi.show', $a->id) }}" class="btn btn-sm btn-outline-secondary" aria-label="Lihat detail presensi {{ $a->user->name ?? '' }}">
                                <i class="bi bi-eye me-1"></i> Detail
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="10" class="text-center py-5 text-muted">
                            <i class="bi bi-inbox fs-2 d-block mb-2"></i> Tidak ada data Presensi pada periode ini.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- ========== CUSTOM PAGINATION (TANPA TEKS INGGRIS) ========== -->
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mt-4 gap-3">
            <div class="text-muted" style="font-size: 13px;">
                Menampilkan <strong>{{ $attendances->firstItem() ?? 0 }}</strong> sampai <strong>{{ $attendances->lastItem() ?? 0 }}</strong> 
                dari <strong>{{ $attendances->total() }}</strong> data
            </div>
            
            @if ($attendances->hasPages())
                <ul class="pagination pagination-sm m-0">
                    {{-- Tombol Previous --}}
                    @if ($attendances->onFirstPage())
                        <li class="page-item disabled"><span class="page-link">&laquo;</span></li>
                    @else
                        <li class="page-item"><a class="page-link" href="{{ $attendances->previousPageUrl() }}" rel="prev">&laquo;</a></li>
                    @endif

                    {{-- Nomor Halaman --}}
                    @foreach ($attendances->links()->elements as $element)
                        @if (is_string($element))
                            <li class="page-item disabled"><span class="page-link">{{ $element }}</span></li>
                        @endif

                        @if (is_array($element))
                            @foreach ($element as $page => $url)
                                @if ($page == $attendances->currentPage())
                                    <li class="page-item active">
                                        <span class="page-link" style="background-color: #1b2636; border-color: #1b2636;">{{ $page }}</span>
                                    </li>
                                @else
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $url }}" style="color: #1b2636;">{{ $page }}</a>
                                    </li>
                                @endif
                            @endforeach
                        @endif
                    @endforeach

                    {{-- Tombol Next --}}
                    @if ($attendances->hasMorePages())
                        <li class="page-item"><a class="page-link" href="{{ $attendances->nextPageUrl() }}" rel="next">&raquo;</a></li>
                    @else
                        <li class="page-item disabled"><span class="page-link">&raquo;</span></li>
                    @endif
                </ul>
            @endif
        </div>
        
    </div>
</div>
@endsection