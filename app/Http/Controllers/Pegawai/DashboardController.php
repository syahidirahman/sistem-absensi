<?php

namespace App\Http\Controllers\Pegawai;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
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

        // === LOGIKA FILTER TANGGAL ===
        $startDateReq = $request->input('start_date');
        $endDateReq = $request->input('end_date');

        if ($startDateReq && $endDateReq) {
            $start = Carbon::parse($startDateReq)->startOfDay();
            $end = Carbon::parse($endDateReq)->endOfDay();
        } else {
            // Default: 7 hari terakhir (kemarin sampai 7 hari ke belakang)
            $start = now()->subDays(7)->startOfDay();
            $end = now()->subDay()->endOfDay();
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
        
        // Looping dari tanggal mulai sampai tanggal selesai
        while ($currentDate <= $end) {
            $dateString = $currentDate->toDateString();
            $dayEng = strtolower($currentDate->format('l'));
            
            // Lewati hari Sabtu & Minggu
            if (!in_array($dayEng, ['saturday', 'sunday'])) {
                if (isset($attendances[$dateString])) {
                    $histories[] = [
                        'is_alpha' => false,
                        'date' => $dateString,
                        'attendance' => $attendances[$dateString]
                    ];
                } else {
                    $histories[] = [
                        'is_alpha' => true,
                        'date' => $dateString,
                    ];
                }
            }
            $currentDate->addDay();
        }

        // Urutkan dari tanggal terbaru ke terlama
        $histories = array_reverse($histories);

        $setting = \App\Models\Setting::first();

        return view('pegawai.dashboard', compact('status', 'histories', 'setting', 'startDateReq', 'endDateReq'));
    }
}