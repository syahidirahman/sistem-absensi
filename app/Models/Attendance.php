<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'attendance_date',
        'check_in_time',
        'check_out_time',
        'latitude',
        'longitude',
        'face_verified',
        'photo_in',
        'photo_out',
    ];

    protected $casts = [
        'attendance_date' => 'date',
        'check_in_time' => 'datetime',
        'check_out_time' => 'datetime',
        'face_verified' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function lateMinutes(?Setting $setting): int
    {
        if (! $this->check_in_time || ! $setting || ! $setting->jam_masuk) {
            return 0;
        }

        $deadline = Carbon::parse($this->check_in_time->toDateString().' '.$setting->jam_masuk)
            ->addMinutes((int) ($setting->toleransi_keterlambatan ?? 0));

        if ($this->check_in_time->lte($deadline)) {
            return 0;
        }

        return (int) floor($deadline->diffInMinutes($this->check_in_time));
    }

    public function formattedLateDuration(?Setting $setting): ?string
    {
        $minutes = $this->lateMinutes($setting);

        if ($minutes <= 0) {
            return null;
        }

        if ($minutes >= 60) {
            $hours = intdiv($minutes, 60);
            $remaining = $minutes % 60;

            return $hours.' Jam'.($remaining > 0 ? ' '.$remaining.' Menit' : '');
        }

        return $minutes.' Menit';
    }
}
