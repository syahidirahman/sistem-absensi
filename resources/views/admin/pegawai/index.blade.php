@extends('layouts.admin')

@section('title', 'Data Pegawai')

@section('content')
<style>
    :root {
        --navy: #1b2636;
        --maroon: #8d1117;
        --gold: #b98212;
    }

    /* Desain Card Wrapper */
    .card-custom {
        border: none;
        border-radius: 15px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.05);
        background: #fff;
        overflow: hidden;
    }

    .card-header-custom {
        background: #fff;
        border-bottom: 2px solid #f1f3f5;
        padding: 20px 25px;
    }

    /* Tombol Tambah */
    .btn-maroon {
        background: var(--maroon);
        color: #fff;
        border-radius: 8px;
        font-weight: 600;
        padding: 10px 20px;
        transition: 0.3s;
        border: none;
    }
    .btn-maroon:hover {
        background: #6b0c11;
        color: #fff;
        transform: translateY(-2px);
    }

    /* Desain Tabel Modern */
    .table-modern {
        margin-bottom: 0;
        width: 100%;
        border-collapse: collapse;
    }

    .table-modern thead th {
        background-color: var(--navy);
        color: #fff;
        font-weight: 600;
        font-size: 13px;
        letter-spacing: 0.5px;
        text-transform: uppercase;
        padding: 15px 20px;
        border: none;
        white-space: nowrap;
    }

    .table-modern tbody td {
        padding: 15px 20px;
        vertical-align: middle;
        border-bottom: 1px solid #f1f3f5;
        font-size: 14px;
        color: #333;
    }

    .table-modern tbody tr:hover {
        background-color: #f8f9fa;
    }
    
    .table-modern tbody tr:last-child td {
        border-bottom: none;
    }

    /* Badges */
    .badge-role {
        padding: 6px 12px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
    }
    .badge-admin { background: #ffe5e5; color: var(--maroon); }
    .badge-pegawai { background: #e0e7ff; color: #3730a3; }
    
    .badge-status {
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }
    .status-aktif { background: #dcfce7; color: #166534; }
    .status-nonaktif { background: #fee2e2; color: #991b1b; }

    /* Tombol Aksi Kecil */
    .btn-action {
        width: 32px;
        height: 32px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        font-size: 14px;
        transition: 0.2s;
        border: none;
        color: white;
    }
    .btn-action:hover { transform: scale(1.1); color: white; }
    
    .btn-edit { background-color: var(--gold); }
    .btn-face { background-color: #3b82f6; } /* Biru */
    .btn-toggle { background-color: #14b8a6; } /* Teal */
    .btn-delete { background-color: #ef4444; } /* Merah */
</style>

<div class="row justify-content-center">
    <div class="col-12">
        <div class="card card-custom">
            
            <!-- Header Card -->
            <div class="card-header-custom d-flex justify-content-between align-items-center flex-wrap gap-3">
                <div>
                    <h4 class="mb-0 fw-bold" style="color: var(--navy);"><i class="bi bi-people-fill me-2 text-maroon"></i>Manajemen Pegawai</h4>
                    <p class="text-muted mb-0 mt-1" style="font-size: 13px;">Kelola data akun, role, dan registrasi wajah pegawai.</p>
                </div>
                <a href="{{ route('admin.pegawai.create') }}" class="btn btn-maroon">
                    <i class="bi bi-plus-lg me-1"></i> Tambah Pegawai
                </a>
            </div>

            <!-- Tabel -->
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-modern align-middle">
                        <thead>
                            <tr>
                                <th class="ps-4">NIP</th>
                                <th>Nama Lengkap</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Status</th>
                                <th class="text-center pe-4">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($pegawai as $p)
                            <tr>
                                <td class="ps-4 fw-bold text-muted">
                                    {{ $p->nip ?? '-' }}
                                </td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        @if($p->foto_profil)
                                            <img src="{{ asset('storage/' . $p->foto_profil) }}" alt="Foto" class="rounded-circle" width="35" height="35" style="object-fit: cover;">
                                        @else
                                            <div class="rounded-circle bg-secondary text-white d-flex align-items-center justify-content-center" style="width: 35px; height: 35px; font-weight: bold;">
                                                {{ substr($p->name, 0, 1) }}
                                            </div>
                                        @endif
                                        <span class="fw-semibold">{{ $p->name }}</span>
                                    </div>
                                </td>
                                <td>{{ $p->email }}</td>
                                <td>
                                    <span class="badge badge-role {{ $p->role == 'admin' ? 'badge-admin' : 'badge-pegawai' }}">
                                        <i class="bi {{ $p->role == 'admin' ? 'bi-shield-lock' : 'bi-person-badge' }} me-1"></i>
                                        {{ ucfirst($p->role) }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge badge-status {{ $p->is_active ? 'status-aktif' : 'status-nonaktif' }}">
                                        {{ $p->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                                <td class="text-center pe-4">
                                    <div class="d-flex justify-content-center gap-1">
                                        <!-- Edit -->
                                        <a href="{{ route('admin.pegawai.edit', $p->id) }}" class="btn btn-action btn-edit" title="Edit Data" aria-label="Edit {{ $p->name }}">
                                            <i class="bi bi-pencil-square" aria-hidden="true"></i>
                                        </a>
                                        
                                        <!-- Daftar Wajah -->
                                        <a href="{{ route('admin.pegawai.face.register', $p->id) }}" class="btn btn-action btn-face" title="Registrasi Wajah" aria-label="Registrasi wajah {{ $p->name }}">
                                            <i class="bi bi-camera" aria-hidden="true"></i>
                                        </a>
                                        
                                        <!-- Toggle Aktif/Nonaktif -->
                                        <form action="{{ route('admin.pegawai.toggle-active', $p->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-action btn-toggle" title="{{ $p->is_active ? 'Nonaktifkan Akun' : 'Aktifkan Akun' }}" aria-label="{{ $p->is_active ? 'Nonaktifkan akun ' . $p->name : 'Aktifkan akun ' . $p->name }}">
                                                <i class="bi bi-arrow-repeat" aria-hidden="true"></i>
                                            </button>
                                        </form>

                                        <!-- Hapus -->
                                        @if(auth()->id() !== $p->id)
                                            <form action="{{ route('admin.pegawai.destroy', $p->id) }}" method="POST" class="d-inline" data-confirm="Apakah Anda yakin ingin menghapus akun ini?">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="btn btn-action btn-delete" title="Hapus Data" aria-label="Hapus {{ $p->name }}">
                                                    <i class="bi bi-trash3" aria-hidden="true"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">
                                    <i class="bi bi-person-x fs-1 text-secondary mb-3 d-block"></i>
                                    <h6 class="fw-bold">Belum Ada Data Pegawai</h6>
                                    <p class="mb-0" style="font-size: 13px;">Silakan tambahkan pegawai baru dengan mengklik tombol di atas.</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            
        </div>
    </div>
</div>
@endsection