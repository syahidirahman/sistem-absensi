<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\FaceEmbedding;
use App\Models\Office;
use App\Models\Setting;
use App\Support\Base64Image;
use Carbon\Carbon;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use InvalidArgumentException;

class AttendanceController extends Controller
{
    private const DESCRIPTOR_SIZE = 128;

    private const FACE_THRESHOLD = 0.45;

    private const CHECKIN_EARLY_MINUTES = 60;

    private function haversineDistance(float $lat1, float $lon1, float $lat2, float $lon2): float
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

    private function euclideanDistance(array $a, array $b): ?float
    {
        if (count($a) !== self::DESCRIPTOR_SIZE || count($b) !== self::DESCRIPTOR_SIZE) {
            return null;
        }

        $sum = 0.0;

        for ($i = 0; $i < self::DESCRIPTOR_SIZE; $i++) {
            if (! is_numeric($a[$i]) || ! is_numeric($b[$i])) {
                return null;
            }

            $diff = (float) $a[$i] - (float) $b[$i];
            $sum += $diff * $diff;
        }

        return sqrt($sum);
    }

    private function authorizedEmployee()
    {
        $user = auth()->user();

        if (! $user) {
            return [null, response()->json(['message' => 'Sesi tidak valid. Silakan login kembali.'], 401)];
        }

        if (! $user->isPegawai()) {
            return [null, response()->json(['message' => 'Akses ditolak. Fitur ini khusus pegawai.'], 403)];
        }

        if (! $user->is_active) {
            return [null, response()->json(['message' => 'Akun Anda tidak aktif. Hubungi admin.'], 403)];
        }

        return [$user, null];
    }

    private function verifyFaceForUser($user, array $descriptor): bool
    {
        $faceData = FaceEmbedding::where('user_id', $user->id)->first();

        if (! $faceData || ! is_array($faceData->descriptor)) {
            return false;
        }

        $distance = $this->euclideanDistance($descriptor, $faceData->descriptor);

        if ($distance === null) {
            return false;
        }

        Log::info('Face verification', [
            'user_id' => $user->id,
            'distance' => $distance,
            'accepted' => $distance < self::FACE_THRESHOLD ? 'YES' : 'NO',
        ]);

        return $distance < self::FACE_THRESHOLD;
    }

    public function checkIn(Request $request)
    {
        [$user, $errorResponse] = $this->authorizedEmployee();
        if ($errorResponse) {
            return $errorResponse;
        }

        $validator = Validator::make($request->all(), [
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'descriptor' => 'required|array|size:'.self::DESCRIPTOR_SIZE,
            'descriptor.*' => 'required|numeric',
            'photo' => 'required|string|max:3145728',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Data presensi tidak valid.',
                'errors' => $validator->errors(),
            ], 422);
        }

        if (! $this->verifyFaceForUser($user, $request->descriptor)) {
            return response()->json([
                'message' => 'Wajah tidak cocok atau belum terdaftar.',
            ], 401);
        }

        $setting = Setting::first();
        $office = Office::first();
        $now = now();
        $today = strtolower($now->format('l'));

        $wfoDays = $setting?->wfo_days ?? ['monday', 'wednesday', 'thursday'];

        if (in_array($today, ['saturday', 'sunday'], true)) {
            return response()->json([
                'message' => 'Hari ini adalah hari libur. Anda tidak perlu melakukan presensi.',
            ], 403);
        }

        $isWfo = in_array($today, $wfoDays, true);

        if ($setting && $setting->jam_masuk && $setting->jam_pulang) {
            $jamMasuk = Carbon::parse($now->toDateString().' '.$setting->jam_masuk);
            $jamBuka = $jamMasuk->copy()->subMinutes(self::CHECKIN_EARLY_MINUTES);
            $jamPulang = Carbon::parse($now->toDateString().' '.$setting->jam_pulang);

            if ($now->lt($jamBuka)) {
                return response()->json([
                    'message' => 'Belum masuk waktu presensi. Presensi dibuka mulai pukul '.$jamBuka->format('H:i').' WITA.',
                ], 403);
            }

            if ($now->gt($jamPulang)) {
                return response()->json([
                    'message' => 'Jam kerja sudah berakhir pukul '.$jamPulang->format('H:i').' WITA.',
                ], 403);
            }
        }

        $distance = 0.0;

        if ($isWfo) {
            $officeLat = (float) ($setting?->office_latitude ?? $office?->latitude ?? 0);
            $officeLng = (float) ($setting?->office_longitude ?? $office?->longitude ?? 0);
            $radius = (int) ($setting?->radius_default ?? $office?->radius ?? 100);

            $distance = $this->haversineDistance(
                (float) $request->latitude,
                (float) $request->longitude,
                $officeLat,
                $officeLng
            );

            if ($distance > $radius) {
                return response()->json([
                    'message' => 'Hari ini jadwal WFO. Anda berada di luar radius kantor.',
                    'distance' => round($distance, 2),
                    'radius' => $radius,
                ], 403);
            }
        }

        $dateToday = $now->toDateString();

        $existing = Attendance::where('user_id', $user->id)
            ->where(function ($q) use ($dateToday) {
                $q->whereDate('attendance_date', $dateToday)
                    ->orWhereDate('check_in_time', $dateToday);
            })
            ->exists();

        if ($existing) {
            return response()->json([
                'message' => 'Anda sudah check-in hari ini.',
            ], 409);
        }

        try {
            $photoPath = Base64Image::storePublic(
                $request->photo,
                'attendance_photos',
                'checkin_'.$user->id,
                ['image/jpeg', 'image/png']
            );
        } catch (InvalidArgumentException $e) {
            return response()->json([
                'message' => $e->getMessage(),
            ], 422);
        }

        try {
            $attendance = Attendance::create([
                'user_id' => $user->id,
                'attendance_date' => $dateToday,
                'check_in_time' => $now,
                'latitude' => $request->latitude,
                'longitude' => $request->longitude,
                'face_verified' => true,
                'photo_in' => $photoPath,
            ]);
        } catch (QueryException $e) {
            Storage::disk('public')->delete($photoPath);

            if (in_array((string) $e->getCode(), ['23000', '23505'], true)) {
                return response()->json([
                    'message' => 'Anda sudah check-in hari ini.',
                ], 409);
            }

            throw $e;
        }

        return response()->json([
            'message' => 'Check-in berhasil!',
            'attendance' => $attendance,
            'distance' => round($distance, 2),
        ], 201);
    }

    public function checkOut(Request $request)
    {
        [$user, $errorResponse] = $this->authorizedEmployee();
        if ($errorResponse) {
            return $errorResponse;
        }

        $validator = Validator::make($request->all(), [
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'descriptor' => 'required|array|size:'.self::DESCRIPTOR_SIZE,
            'descriptor.*' => 'required|numeric',
            'photo' => 'required|string|max:3145728',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Data presensi tidak valid.',
                'errors' => $validator->errors(),
            ], 422);
        }

        if (! $this->verifyFaceForUser($user, $request->descriptor)) {
            return response()->json([
                'message' => 'Wajah tidak cocok atau belum terdaftar.',
            ], 401);
        }

        $now = now();
        $dateToday = $now->toDateString();

        $attendance = Attendance::where('user_id', $user->id)
            ->where(function ($q) use ($dateToday) {
                $q->whereDate('attendance_date', $dateToday)
                    ->orWhereDate('check_in_time', $dateToday);
            })
            ->first();

        if (! $attendance) {
            return response()->json([
                'message' => 'Anda belum check-in hari ini.',
            ], 404);
        }

        if ($attendance->check_out_time) {
            return response()->json([
                'message' => 'Anda sudah check-out hari ini.',
            ], 409);
        }

        $setting = Setting::first();
        $office = Office::first();

        if ($setting && $setting->jam_masuk && $setting->jam_pulang) {
            $selisihTelat = $attendance->lateMinutes($setting);
            $jamPulangStandar = Carbon::parse($dateToday.' '.$setting->jam_pulang);
            $jamPulangDisesuaikan = $jamPulangStandar->copy()->addMinutes($selisihTelat);

            if ($now->lt($jamPulangDisesuaikan)) {
                $formatJamPulang = $jamPulangDisesuaikan->format('H:i');

                $message = $selisihTelat > 0
                    ? "Belum bisa check-out. Anda terlambat {$selisihTelat} menit hari ini, sehingga jam pulang Anda disesuaikan menjadi pukul {$formatJamPulang} WITA."
                    : "Belum bisa check-out. Jam pulang kerja pukul {$formatJamPulang} WITA.";

                return response()->json(['message' => $message], 403);
            }
        }

        $todayName = strtolower($now->format('l'));
        $wfoDays = $setting?->wfo_days ?? ['monday', 'wednesday', 'thursday'];
        $isWfo = in_array($todayName, $wfoDays, true);

        if ($isWfo) {
            $officeLat = (float) ($setting?->office_latitude ?? $office?->latitude ?? 0);
            $officeLng = (float) ($setting?->office_longitude ?? $office?->longitude ?? 0);
            $radius = (int) ($setting?->radius_default ?? $office?->radius ?? 100);

            $distance = $this->haversineDistance(
                (float) $request->latitude,
                (float) $request->longitude,
                $officeLat,
                $officeLng
            );

            if ($distance > $radius) {
                return response()->json([
                    'message' => 'Hari ini jadwal WFO. Anda di luar radius kantor untuk check-out.',
                    'distance' => round($distance, 2),
                    'radius' => $radius,
                ], 403);
            }
        }

        try {
            $photoPath = Base64Image::storePublic(
                $request->photo,
                'attendance_photos',
                'checkout_'.$user->id,
                ['image/jpeg', 'image/png']
            );
        } catch (InvalidArgumentException $e) {
            return response()->json([
                'message' => $e->getMessage(),
            ], 422);
        }

        try {
            $attendance->check_out_time = $now;
            $attendance->photo_out = $photoPath;
            $attendance->save();
        } catch (\Throwable $e) {
            Storage::disk('public')->delete($photoPath);
            throw $e;
        }

        return response()->json([
            'message' => 'Check-out berhasil!',
            'attendance' => $attendance,
        ]);
    }

    public function verify(Request $request)
    {
        [$user, $errorResponse] = $this->authorizedEmployee();
        if ($errorResponse) {
            return $errorResponse;
        }

        $validator = Validator::make($request->all(), [
            'descriptor' => 'required|array|size:'.self::DESCRIPTOR_SIZE,
            'descriptor.*' => 'required|numeric',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'valid' => false,
                'message' => 'Data wajah tidak valid.',
            ], 422);
        }

        if ($this->verifyFaceForUser($user, $request->descriptor)) {
            return response()->json([
                'valid' => true,
                'user' => $user->name,
            ]);
        }

        return response()->json([
            'valid' => false,
            'message' => 'Wajah tidak cocok atau belum terdaftar.',
        ], 401);
    }
}
