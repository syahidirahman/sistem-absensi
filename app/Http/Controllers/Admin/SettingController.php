<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class SettingController extends Controller
{
    public function index()
    {
        $setting = Setting::first();

        if (! $setting) {
            $setting = Setting::create([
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

        return view('admin.setting.index', compact('setting'));
    }

    public function update(Request $request)
    {
        $allowedDays = 'in:monday,tuesday,wednesday,thursday,friday,saturday,sunday';

        $validator = Validator::make($request->all(), [
            'jam_masuk' => 'required|date_format:H:i',
            'jam_pulang' => 'required|date_format:H:i|after:jam_masuk',
            'toleransi_keterlambatan' => 'required|integer|min:0|max:120',
            'radius_default' => 'required|integer|min:10|max:100000',
            'office_latitude' => 'required|numeric|between:-90,90',
            'office_longitude' => 'required|numeric|between:-180,180',
            'wfo_days' => 'nullable|array',
            'wfo_days.*' => $allowedDays,
            'wfh_days' => 'nullable|array',
            'wfh_days.*' => $allowedDays,
        ]);

        $wfoDays = array_values(array_unique($request->input('wfo_days', [])));
        $wfhDays = array_values(array_unique($request->input('wfh_days', [])));

        $validator->after(function ($v) use ($wfoDays, $wfhDays) {
            if (! empty(array_intersect($wfoDays, $wfhDays))) {
                $v->errors()->add('wfo_days', 'Hari yang sama tidak boleh dipilih sekaligus sebagai WFO dan WFH.');
            }
        });

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $setting = Setting::first() ?? new Setting();
        $setting->jam_masuk = $request->jam_masuk.':00';
        $setting->jam_pulang = $request->jam_pulang.':00';
        $setting->toleransi_keterlambatan = $request->toleransi_keterlambatan;
        $setting->radius_default = $request->radius_default;
        $setting->office_latitude = $request->office_latitude;
        $setting->office_longitude = $request->office_longitude;
        $setting->wfo_days = $wfoDays;
        $setting->wfh_days = $wfhDays;
        $setting->save();

        return redirect()->route('admin.setting.index')->with('success', 'Pengaturan sistem berhasil disimpan!');
    }
}
