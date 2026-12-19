<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    use HasFactory;

    protected $fillable = [
        'jam_masuk',
        'jam_pulang',
        'toleransi_keterlambatan',
        'radius_default',
        'office_latitude',
        'office_longitude',
        'wfo_days',
        'wfh_days',
    ];

    protected $casts = [
        'wfo_days' => 'array',
        'wfh_days' => 'array',
    ];

    public function lateCutoffTime(): string
    {
        $jamMasuk = $this->jam_masuk ?: '08:00:00';
        $toleransi = (int) ($this->toleransi_keterlambatan ?? 0);

        return Carbon::parse($jamMasuk)->addMinutes($toleransi)->format('H:i:s');
    }
}
