<?php

namespace App\Http\Controllers\Pegawai;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Setting;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $today = now()->toDateString();

        $attendanceToday = Attendance::where('user_id', $user->id)
            ->whereDate('check_in_time', $today)
            ->first();

        $status = 'Belum presensi';
        if ($attendanceToday) {
            $status = $attendanceToday->check_out_time
                ? 'Sudah Check-In & Check-Out'
                : 'Sudah Check-In, belum Check-Out';
        }

        $setting = Setting::first();

        $validated = $request->validate([
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
        ]);

        $startDateReq = $validated['start_date'] ?? null;
        $endDateReq = $validated['end_date'] ?? null;

        if ($startDateReq && $endDateReq) {
            $start = Carbon::parse($startDateReq)->startOfDay();
            $end = Carbon::parse($endDateReq)->endOfDay();

            if ($start->diffInDays($end) > 366) {
                return redirect()->route('pegawai.dashboard')
                    ->with('error', 'Rentang filter maksimal 366 hari.');
            }
        } else {
            $start = now()->subDays(6)->startOfDay();
            $end = now()->endOfDay();
        }

        $attendances = Attendance::where('user_id', $user->id)
            ->whereBetween('check_in_time', [$start, $end])
            ->get()
            ->keyBy(fn ($item) => $item->check_in_time->toDateString());

        $histories = [];
        $currentDate = $start->copy();
        $userCreatedDate = $user->created_at ? $user->created_at->copy()->startOfDay() : now()->subYears(10);

        while ($currentDate <= $end) {
            $dateString = $currentDate->toDateString();
            $dayEng = strtolower($currentDate->format('l'));

            if (in_array($dayEng, ['saturday', 'sunday'], true) || $currentDate->lt($userCreatedDate)) {
                $currentDate->addDay();
                continue;
            }

            if (isset($attendances[$dateString])) {
                $histories[] = [
                    'is_alpha' => false,
                    'date' => $dateString,
                    'attendance' => $attendances[$dateString],
                ];
            } elseif ($currentDate->isToday()) {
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

            $currentDate->addDay();
        }

        $histories = array_reverse($histories);

        return view('pegawai.dashboard', compact('status', 'histories', 'setting', 'startDateReq', 'endDateReq'));
    }
}
