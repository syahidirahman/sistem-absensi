<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        if (Setting::exists()) {
            return;
        }

        Setting::create([
            'jam_masuk' => '08:00:00',
            'jam_pulang' => '16:00:00',
            'toleransi_keterlambatan' => 15,
            'radius_default' => 100,
            'office_latitude' => -3.3282,
            'office_longitude' => 114.587919,
            'wfo_days' => ['monday', 'wednesday', 'thursday'],
            'wfh_days' => ['tuesday', 'friday'],
        ]);
    }
}
