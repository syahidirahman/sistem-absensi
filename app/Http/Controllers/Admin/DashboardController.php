<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Setting;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $setting = Setting::first();
        $lateCutoff = $setting ? $setting->lateCutoffTime() : '08:15:00';

        $activeEmployeeIds = User::where('role', 'pegawai')
            ->where('is_active', true)
            ->select('id');

        $totalPegawai = User::where('role', 'pegawai')->count();

        $totalHadir = Attendance::whereDate('check_in_time', today())
            ->whereIn('user_id', $activeEmployeeIds)
            ->distinct()
            ->count('user_id');

        $totalTerlambat = Attendance::whereDate('check_in_time', today())
            ->whereIn('user_id', $activeEmployeeIds)
            ->whereTime('check_in_time', '>', $lateCutoff)
            ->distinct()
            ->count('user_id');

        if (now()->isWeekend()) {
            $totalAlpha = 0;
        } else {
            $pegawaiWajibPresensi = User::where('role', 'pegawai')
                ->where('is_active', true)
                ->whereDate('created_at', '<', today())
                ->select('id');

            $pegawaiSudahHadir = Attendance::whereDate('check_in_time', today())
                ->whereIn('user_id', $pegawaiWajibPresensi)
                ->distinct()
                ->count('user_id');

            $totalAlpha = max(0, $pegawaiWajibPresensi->count() - $pegawaiSudahHadir);
        }

        return view('admin.dashboard', compact(
            'totalPegawai',
            'totalHadir',
            'totalTerlambat',
            'totalAlpha',
            'setting'
        ));
    }
}
