<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\User;
use App\Models\Setting;

class DashboardController extends Controller
{
    public function index()
    {
        // Total seluruh pegawai
        $totalPegawai = User::where('role', 'pegawai')->count();

        // Total pegawai yang sudah melakukan presensi hari ini
        $totalHadir = Attendance::whereDate('check_in_time', today())
            ->count();

        // Total pegawai yang terlambat
        $totalTerlambat = Attendance::whereDate('check_in_time', today())
            ->whereTime('check_in_time', '>', '08:00:00')
            ->count();

        /*
         * Pegawai yang sudah terdaftar sebelum hari ini
         * menjadi dasar perhitungan Alpha.
         *
         * Akun yang baru dibuat hari ini tidak dihitung Alpha.
         */
        $pegawaiWajibPresensi = User::where('role', 'pegawai')
            ->whereDate('created_at', '<', today())
            ->select('id');

        // Hitung pegawai yang sudah hadir dari kelompok tersebut
        $pegawaiSudahHadir = Attendance::whereDate('check_in_time', today())
            ->whereIn('user_id', $pegawaiWajibPresensi)
            ->distinct()
            ->count('user_id');

        // Hitung Alpha
        $totalAlpha = max(
            0,
            $pegawaiWajibPresensi->count() - $pegawaiSudahHadir
        );

        // Pengaturan sistem
        $setting = Setting::first();

        // Kirim data ke dashboard
        return view('admin.dashboard', compact(
            'totalPegawai',
            'totalHadir',
            'totalTerlambat',
            'totalAlpha',
            'setting'
        ));
    }
}