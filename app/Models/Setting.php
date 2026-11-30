<?php

namespace App\Models;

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
    'office_latitude',  // <-- Pastikan ada
    'office_longitude', // <-- Pastikan ada
    'wfo_days',
    'wfh_days',
];

    protected $casts = [
        'wfo_days' => 'array',
        'wfh_days' => 'array',
    ];
}