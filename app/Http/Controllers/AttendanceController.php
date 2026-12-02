<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Office;
use App\Models\FaceEmbedding;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class AttendanceController extends Controller
{
    private function haversineDistance($lat1, $lon1, $lat2, $lon2)
    {
        $earthRadius = 6371000;
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);
        $a = sin($dLat / 2) * sin($dLat / 2) +
             cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
             sin($dLon / 2) * sin($dLon / 2);
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
        return $earthRadius * $c;
    }

    private function euclideanDistance($a, $b)
    {
        $sum = 0;
        for ($i = 0; $i < count($a); $i++) {
            $sum += pow($a[$i] - $b[$i], 2);
        }
        return sqrt($sum);
    }

    private function verifyFaceForLoggedInUser($descriptor)
    {
        $user = auth()->user();
        if (!$user) return null;

        $faceData = FaceEmbedding::where('user_id', $user->id)->first();
        if (!$faceData || !$faceData->descriptor) return null;

        $distance = $this->euclideanDistance($descriptor, $faceData->descriptor);
        $threshold = 0.45;

        Log::info('Face verification', [
            'user' => $user->name,
            'distance' => $distance,
            'accepted' => $distance < $threshold ? 'YES' : 'NO'
        ]);

        return ($distance < $threshold) ? $user : null;
    }

    public function checkIn(Request $request)
    {
        $validator = Validator::make($request->all(), [
    'latitude' => 'required|numeric',
    'longitude' => 'required|numeric',
    'descriptor' => 'required|array|size:128', // <-- VALIDASI KETAT: Harus 128 angka
    'photo' => 'required|string|starts_with:data:image/jpeg;base64', // <-- Wajib berupa gambar valid
]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $user = $this->verifyFaceForLoggedInUser($request->descriptor);
        if (!$user) {
            return response()->json(['message' => 'Wajah tidak cocok atau belum terdaftar'], 401);
        }

        if (!$user->is_active) {
            return response()->json(['message' => 'Akun tidak aktif'], 403);
        }

        $setting = Setting::first();
        $office = Office::first();
        
        $today = strtolower(now()->format('l'));
        $wfoDays = $setting->wfo_days ?? ['monday', 'wednesday', 'thursday'];
        $wfhDays = $setting->wfh_days ?? ['tuesday', 'friday'];

        if (in_array($today, ['saturday', 'sunday'])) {
            return response()->json(['message' => 'Hari ini adalah hari libur. Anda tidak perlu absen.'], 403);
        }

        $isWfo = in_array($today, $wfoDays);

        if ($setting && $setting->jam_masuk) {
            $jamMasuk = \Carbon\Carbon::parse($setting->jam_masuk)->format('H:i:s');
            $jamPulang = \Carbon\Carbon::parse($setting->jam_pulang)->format('H:i:s');
            $sekarang = now()->format('H:i:s');
            
            if ($sekarang < $jamMasuk) {
                return response()->json(['message' => "Belum masuk jam kerja. Presensi mulai pukul " . \Carbon\Carbon::parse($setting->jam_masuk)->format('H:i') . "."], 403);
            }

            if ($sekarang > $jamPulang) {
                return response()->json(['message' => "Jam kerja sudah berakhir pukul " . \Carbon\Carbon::parse($setting->jam_pulang)->format('H:i') . "."], 403);
            }
        }

        $distance = 0;
        $radius = 0;
        
        if ($isWfo) {
            $office_lat = $setting->office_latitude ?? ($office->latitude ?? 0);
            $office_lng = $setting->office_longitude ?? ($office->longitude ?? 0);
            $radius = $setting->radius_default ?? ($office->radius ?? 100);

            $distance = $this->haversineDistance(
                $request->latitude,
                $request->longitude,
                $office_lat,
                $office_lng
            );

            if ($distance > $radius) {
                return response()->json([
                    'message' => 'Hari ini jadwal WFO. Anda berada di luar radius kantor.',
                    'distance' => round($distance, 2),
                    'radius' => $radius
                ], 403);
            }
        }

        $dateToday = now()->toDateString();
        $existing = Attendance::where('user_id', $user->id)
                              ->whereDate('check_in_time', $dateToday)
                              ->first();

        if ($existing) {
            return response()->json(['message' => 'Anda sudah check-in hari ini'], 409);
        }

        $attendance = Attendance::create([
            'user_id' => $user->id,
            'check_in_time' => now(),
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'face_verified' => true,
        ]);

        if ($request->photo) {
            try {
                $imageData = base64_decode(preg_replace('#^data:image/\w+;base64,#i', '', $request->photo));
                $filename = 'checkin_' . $user->id . '_' . time() . '.jpg';
                Storage::disk('public')->put('attendance_photos/' . $filename, $imageData);
                $attendance->photo_in = 'attendance_photos/' . $filename;
                $attendance->save();
            } catch (\Exception $e) {
                \Log::error('Gagal simpan foto in: ' . $e->getMessage());
            }
        }

        return response()->json([
            'message' => 'Check-in berhasil!',
            'attendance' => $attendance,
            'distance' => round($distance, 2)
        ], 201);
    }

    public function checkOut(Request $request)
{
    $validator = Validator::make($request->all(), [
    'latitude' => 'required|numeric',
    'longitude' => 'required|numeric',
    'descriptor' => 'required|array|size:128', // <-- VALIDASI KETAT: Harus 128 angka
    'photo' => 'required|string|starts_with:data:image/jpeg;base64', // <-- Wajib berupa gambar valid
]);

    if ($validator->fails()) {
        return response()->json(['errors' => $validator->errors()], 422);
    }

    $user = $this->verifyFaceForLoggedInUser($request->descriptor);
    if (!$user) {
        return response()->json(['message' => 'Wajah tidak cocok atau belum terdaftar'], 401);
    }

    $today = now()->toDateString();
    $attendance = Attendance::where('user_id', $user->id)
                            ->whereDate('check_in_time', $today)
                            ->first();

    if (!$attendance) {
        return response()->json(['message' => 'Anda belum check-in hari ini'], 404);
    }

    if ($attendance->check_out_time) {
        return response()->json(['message' => 'Anda sudah check-out'], 409);
    }

    $setting = Setting::first();
    $office = Office::first();
    
    // === LOGIKA KOMPENSASI KETERLAMBATAN ===
    if ($setting && $setting->jam_masuk && $setting->jam_pulang) {
        $jamMasuk = \Carbon\Carbon::parse($setting->jam_masuk);
        $toleransi = $setting->toleransi_keterlambatan ?? 0;
        $batasTepatWaktu = $jamMasuk->copy()->addMinutes($toleransi);

        $checkInTime = \Carbon\Carbon::parse($attendance->check_in_time);
        $selisihTelat = 0;

        // Jika check-in melewati batas toleransi
        if ($checkInTime->gt($batasTepatWaktu)) {
            $selisihTelat = abs(round($checkInTime->diffInMinutes($batasTepatWaktu)));
        }

        perbaikan-sistem-absensi
        $setting = Setting::first();
        $office = Office::first();
        
        // === LOGIKA KOMPENSASI KETERLAMBATAN ===
        if ($setting && $setting->jam_masuk && $setting->jam_pulang) {
            $jamMasuk = \Carbon\Carbon::parse($setting->jam_masuk);
            $toleransi = $setting->toleransi_keterlambatan ?? 0;
            $batasTepatWaktu = $jamMasuk->copy()->addMinutes($toleransi);

            $checkInTime = \Carbon\Carbon::parse($attendance->check_in_time);
            $selisihTelat = 0;

            if ($checkInTime->gt($batasTepatWaktu)) {
                $selisihTelat = abs(round($checkInTime->diffInMinutes($batasTepatWaktu)));
            }

            $jamPulangStandar = \Carbon\Carbon::parse($setting->jam_pulang);
            $jamPulangDisesuaikan = $jamPulangStandar->copy()->addMinutes($selisihTelat);

            // Cek apakah sekarang sudah melewati jam pulang yang disesuaikan
            if (now()->lt($jamPulangDisesuaikan)) {
                $formatJamPulang = $jamPulangDisesuaikan->format('H:i');
                return response()->json([
                    'message' => "Belum bisa check-out. Anda terlambat {$selisihTelat} menit hari ini, sehingga jam pulang Anda disesuaikan menjadi pukul {$formatJamPulang} WITA."
                ], 403);
            }
        }

        $todayName = strtolower(now()->format('l'));
        $wfoDays = $setting->wfo_days ?? ['monday', 'wednesday', 'thursday'];
        $isWfo = in_array($todayName, $wfoDays);

        if ($isWfo) {
            $office_lat = $setting->office_latitude ?? ($office->latitude ?? 0);
            $office_lng = $setting->office_longitude ?? ($office->longitude ?? 0);
            $radius = $setting->radius_default ?? ($office->radius ?? 100);

            $distance = $this->haversineDistance(
                $request->latitude,
                $request->longitude,
                $office_lat,
                $office_lng
            );
=======
        // Jam pulang standar + menit keterlambatan
        $jamPulangStandar = \Carbon\Carbon::parse($setting->jam_pulang);
        $jamPulangDisesuaikan = $jamPulangStandar->copy()->addMinutes($selisihTelat);
        main

        // Cek apakah sekarang sudah melewati jam pulang yang disesuaikan
        if (now()->lt($jamPulangDisesuaikan)) {
            $formatJamPulang = $jamPulangDisesuaikan->format('H:i');
            return response()->json([
                'message' => "Belum bisa check-out. Anda terlambat {$selisihTelat} menit hari ini, sehingga jam pulang Anda disesuaikan menjadi pukul {$formatJamPulang} WITA."
            ], 403);
        }
    }
    // =======================================

    // Validasi Radius
    $todayName = strtolower(now()->format('l'));
    $wfoDays = $setting->wfo_days ?? ['monday', 'wednesday', 'thursday'];
    $isWfo = in_array($todayName, $wfoDays);

    if ($isWfo) {
        $office_lat = $setting->office_latitude ?? ($office->latitude ?? 0);
        $office_lng = $setting->office_longitude ?? ($office->longitude ?? 0);
        $radius = $setting->radius_default ?? ($office->radius ?? 100);

        $distance = $this->haversineDistance(
            $request->latitude,
            $request->longitude,
            $office_lat,
            $office_lng
        );

        if ($distance > $radius) {
            return response()->json([
                'message' => 'Hari ini jadwal WFO. Anda di luar radius untuk check-out.',
                'distance' => round($distance, 2),
                'radius' => $radius
            ], 403);
        }
    }

    $attendance->check_out_time = now();
    $attendance->save();

    if ($request->photo) {
        try {
            $imageData = base64_decode(preg_replace('#^data:image/\w+;base64,#i', '', $request->photo));
            $filename = 'checkout_' . $user->id . '_' . time() . '.jpg';
            Storage::disk('public')->put('attendance_photos/' . $filename, $imageData);
            $attendance->photo_out = 'attendance_photos/' . $filename;
            $attendance->save();
        } catch (\Exception $e) {
            \Log::error('Gagal simpan foto out: ' . $e->getMessage());
        }
    }

    return response()->json([
        'message' => 'Check-out berhasil!',
        'attendance' => $attendance
    ]);
}

    public function verify(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'descriptor' => 'required|array',
        ]);

        if ($validator->fails()) {
            return response()->json(['valid' => false, 'message' => 'Data tidak lengkap'], 422);
        }

        $user = $this->verifyFaceForLoggedInUser($request->descriptor);
        if ($user) {
            return response()->json(['valid' => true, 'user' => $user->name]);
        }

        return response()->json(['valid' => false, 'message' => 'Wajah tidak cocok'], 401);
    }
}