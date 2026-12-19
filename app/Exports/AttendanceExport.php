<?php

namespace App\Exports;

use App\Models\Attendance;
use App\Models\Setting;
use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class AttendanceExport implements FromQuery, WithHeadings, WithMapping, WithStyles
{
    protected $request;

    protected ?Setting $setting;

    protected int $counter = 0;

    public function __construct($request)
    {
        $this->request = $request;
        $this->setting = Setting::first();
    }

    public function query(): Builder
    {
        $query = Attendance::with('user')
            ->whereDate('check_in_time', '>=', $this->request->tanggal_mulai)
            ->whereDate('check_in_time', '<=', $this->request->tanggal_selesai);

        if ($this->request->pegawai_id) {
            $query->where('user_id', $this->request->pegawai_id);
        }

        return $query->orderBy('check_in_time', 'desc');
    }

    public function headings(): array
    {
        return [
            'No',
            'Nama Pegawai',
            'Tanggal',
            'Check-In',
            'Check-Out',
            'Lokasi Check-In',
            'Lokasi Check-Out',
            'Status',
            'Keterlambatan',
        ];
    }

    public function map($attendance): array
    {
        $this->counter++;

        $lateDuration = $attendance->formattedLateDuration($this->setting);
        $status = $lateDuration ? 'Terlambat' : 'Tepat Waktu';
        $telat = $lateDuration ?? '-';

        $coords = ($attendance->latitude !== null && $attendance->longitude !== null)
            ? $attendance->latitude.', '.$attendance->longitude
            : '-';

        return [
            $this->counter,
            $attendance->user->name ?? '-',
            $attendance->check_in_time ? $attendance->check_in_time->format('d-m-Y') : '-',
            $attendance->check_in_time ? $attendance->check_in_time->format('H:i:s') : '-',
            $attendance->check_out_time ? $attendance->check_out_time->format('H:i:s') : '-',
            $coords,
            $attendance->check_out_time ? $coords : '-',
            $status,
            $telat,
        ];
    }

    public function styles(Worksheet $sheet): ?array
    {
        return [
            1 => ['font' => ['bold' => true, 'size' => 12]],
        ];
    }
}
