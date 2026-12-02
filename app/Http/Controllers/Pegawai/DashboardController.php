<?php

namespace App\Http\Controllers\Pegawai;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Setting;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $today = now()->toDateString();

        $attendanceToday = Attendance::where('user_id', $user->id)
                                     ->whereDate('check_in_time', $today)
                                     ->first();

        $status = 'Belum absen';
        if ($attendanceToday) {
            if ($attendanceToday->check_out_time) {
                $status = 'Sudah Check-In & Check-Out';
            } else {
                $status = 'Sudah Check-In, belum Check-Out';
            }
        }

        $setting = Setting::first();
        
        // === LOGIKA FILTER TANGGAL ===
        $startDateReq = $request->input('start_date');
        $endDateReq = $request->input('end_date');

        if ($startDateReq && $endDateReq) {
            $start = Carbon::parse($startDateReq)->startOfDay();
            $end = Carbon::parse($endDateReq)->endOfDay();
        } else {
            // Default: 7 hari terakhir (termasuk hari ini)
            $start = now()->subDays(6)->startOfDay();
            $end = now()->endOfDay();
        }

        // Ambil data absensi berdasarkan rentang tanggal
        $attendances = Attendance::where('user_id', $user->id)
                                 ->whereBetween('check_in_time', [$start, $end])
                                 ->get()
                                 ->keyBy(function($item) {
                                     return $item->check_in_time->toDateString();
                                 });

        $histories = [];
        $currentDate = $start->copy();
        
        $userCreatedDate = $user->created_at ? $user->created_at->startOfDay() : now()->subYears(10);

        // Looping dari tanggal mulai sampai tanggal selesai
        while ($currentDate <= $end) {
            $dateString = $currentDate->toDateString();
            $dayEng = strtolower($currentDate->format('l'));
            
            // 1. LEWATI WEEKEND DAN SEBELUM AKUN DIBUAT
            if (in_array($dayEng, ['saturday', 'sunday']) || $currentDate->lt($userCreatedDate)) {
                $currentDate->addDay();
                continue; 
            }

            if (isset($attendances[$dateString])) {
                // Jika ada data absen
                $histories[] = [
                    'is_alpha' => false,
                    'date' => $dateString,
                    'attendance' => $attendances[$dateString]
                ];
            } else {
                // Jika TIDAK ada data absen
                // Khusus hari ini, kita beri penanda khusus (belum absen) agar tidak langsung Alpa
                if ($currentDate->isToday()) {
                    $histories[] = [
                        'is_today' => true,
                        'is_alpha' => false,
                        'date' => $dateString,
                    ];
                } else {
                    $histories[] = [
                        'is_today' => false,
                        'is_alpha' => true,
                        'date' => $dateString,
                    ];
                }
            }
            $currentDate->addDay();
        }

        // Urutkan dari tanggal terbaru ke terlama
        $histories = array_reverse($histories);

        return view('pegawai.dashboard', compact('status', 'histories', 'setting', 'startDateReq', 'endDateReq'));
    }
}