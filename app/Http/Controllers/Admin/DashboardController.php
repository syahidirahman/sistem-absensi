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
        // Mengambil data statistik pegawai
        $totalPegawai = User::where('role', 'pegawai')->count();

        $totalHadir = Attendance::whereDate('check_in_time', today())
            ->count();

        $totalTerlambat = Attendance::whereDate('check_in_time', today())
            ->whereTime('check_in_time', '>', '08:00:00')
            ->count();

        $totalAlpha = $totalPegawai -
            Attendance::whereDate('check_in_time', today())
                ->distinct('user_id')
                ->count('user_id');

        // Mengambil pengaturan sistem dari database
        $setting = Setting::first();

        // Mengirim semua data ke halaman dashboard
        return view('admin.dashboard', compact(
            'totalPegawai',
            'totalHadir',
            'totalTerlambat',
            'totalAlpha',
            'setting'
        ));
    }
}