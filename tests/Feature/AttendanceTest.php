<?php

namespace Tests\Feature;

use App\Models\Attendance;
use App\Models\FaceEmbedding;
use App\Models\Setting;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AttendanceTest extends TestCase
{
    use RefreshDatabase;

    private function sampleDescriptor(float $value = 0.1): array
    {
        return array_fill(0, 128, $value);
    }

    private function samplePngDataUri(): string
    {
        return 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+a8b8AAAAASUVORK5CYII=';
    }

    private function createPegawaiWithFace(): User
    {
        $user = User::factory()->create([
            'role' => 'pegawai',
            'nip' => '19950101001',
            'is_active' => true,
        ]);

        FaceEmbedding::create([
            'user_id' => $user->id,
            'descriptor' => $this->sampleDescriptor(0.1),
        ]);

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

        return $user;
    }

    public function test_verify_rejects_empty_descriptor_bypass(): void
    {
        $user = $this->createPegawaiWithFace();

        $response = $this->actingAs($user)->postJson(route('pegawai.absensi.verify'), [
            'descriptor' => [],
        ]);

        $response->assertStatus(422)
            ->assertJson(['valid' => false]);
    }

    public function test_verify_accepts_matching_descriptor_and_rejects_mismatch(): void
    {
        $user = $this->createPegawaiWithFace();

        $this->actingAs($user)->postJson(route('pegawai.absensi.verify'), [
            'descriptor' => $this->sampleDescriptor(0.1),
        ])->assertOk()->assertJson(['valid' => true]);

        $this->actingAs($user)->postJson(route('pegawai.absensi.verify'), [
            'descriptor' => $this->sampleDescriptor(0.9),
        ])->assertStatus(401)->assertJson(['valid' => false]);
    }

    public function test_pegawai_can_check_in_early_within_60_minutes_and_cannot_double_check_in(): void
    {
        Storage::fake('public');
        Carbon::setTestNow(Carbon::parse('2026-12-21 07:30:00', 'Asia/Makassar')); // Monday (WFO)

        $user = $this->createPegawaiWithFace();

        $payload = [
            'latitude' => -3.3282,
            'longitude' => 114.587919,
            'descriptor' => $this->sampleDescriptor(0.1),
            'photo' => $this->samplePngDataUri(),
        ];

        $response = $this->actingAs($user)->postJson(route('pegawai.absensi.check-in'), $payload);
        $response->assertStatus(201);

        $attendance = Attendance::first();
        $this->assertNotNull($attendance);
        $this->assertNotNull($attendance->photo_in);
        Storage::disk('public')->assertExists($attendance->photo_in);

        // Check-in kedua di hari yang sama harus ditolak 409.
        $this->actingAs($user)->postJson(route('pegawai.absensi.check-in'), $payload)
            ->assertStatus(409);

        Carbon::setTestNow();
    }

    public function test_check_in_rejects_outside_wfo_radius_and_invalid_photo(): void
    {
        Storage::fake('public');
        Carbon::setTestNow(Carbon::parse('2026-12-21 08:05:00', 'Asia/Makassar')); // Monday (WFO)

        $user = $this->createPegawaiWithFace();

        $this->actingAs($user)->postJson(route('pegawai.absensi.check-in'), [
            'latitude' => -6.2000,
            'longitude' => 106.8166,
            'descriptor' => $this->sampleDescriptor(0.1),
            'photo' => $this->samplePngDataUri(),
        ])->assertStatus(403);

        $this->actingAs($user)->postJson(route('pegawai.absensi.check-in'), [
            'latitude' => -3.3282,
            'longitude' => 114.587919,
            'descriptor' => $this->sampleDescriptor(0.1),
            'photo' => 'data:image/png;base64,bm90LWFuLWltYWdl',
        ])->assertStatus(422);

        Carbon::setTestNow();
    }

    public function test_check_out_early_on_time_does_not_say_late_0_minutes(): void
    {
        Storage::fake('public');
        Carbon::setTestNow(Carbon::parse('2026-12-21 07:55:00', 'Asia/Makassar'));

        $user = $this->createPegawaiWithFace();
        Attendance::create([
            'user_id' => $user->id,
            'attendance_date' => '2026-12-21',
            'check_in_time' => Carbon::parse('2026-12-21 07:55:00', 'Asia/Makassar'),
            'latitude' => -3.3282,
            'longitude' => 114.587919,
            'face_verified' => true,
        ]);

        Carbon::setTestNow(Carbon::parse('2026-12-21 15:00:00', 'Asia/Makassar'));

        $response = $this->actingAs($user)->postJson(route('pegawai.absensi.check-out'), [
            'latitude' => -3.3282,
            'longitude' => 114.587919,
            'descriptor' => $this->sampleDescriptor(0.1),
            'photo' => $this->samplePngDataUri(),
        ]);

        $response->assertStatus(403);
        $this->assertStringNotContainsString('terlambat 0 menit', $response->json('message'));

        Carbon::setTestNow();
    }

    public function test_historical_attendance_calculates_lateness_against_its_own_date(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-12-21 09:00:00', 'Asia/Makassar'));

        $setting = Setting::create([
            'jam_masuk' => '08:00:00',
            'jam_pulang' => '16:00:00',
            'toleransi_keterlambatan' => 15,
            'radius_default' => 100,
        ]);

        $user = User::factory()->create(['role' => 'pegawai']);

        $pastLate = Attendance::create([
            'user_id' => $user->id,
            'attendance_date' => '2026-12-10',
            'check_in_time' => Carbon::parse('2026-12-10 08:45:00', 'Asia/Makassar'),
            'face_verified' => true,
        ]);

        $pastOnTime = Attendance::create([
            'user_id' => $user->id,
            'attendance_date' => '2026-12-11',
            'check_in_time' => Carbon::parse('2026-12-11 08:10:00', 'Asia/Makassar'),
            'face_verified' => true,
        ]);

        $this->assertSame(30, $pastLate->lateMinutes($setting));
        $this->assertSame('30 Menit', $pastLate->formattedLateDuration($setting));
        $this->assertSame(0, $pastOnTime->lateMinutes($setting));
        $this->assertNull($pastOnTime->formattedLateDuration($setting));

        Carbon::setTestNow();
    }

    public function test_pegawai_dashboard_rejects_excessive_date_range(): void
    {
        $user = $this->createPegawaiWithFace();

        $response = $this->actingAs($user)->get(route('pegawai.dashboard', [
            'start_date' => '2000-01-01',
            'end_date' => '2026-12-31',
        ]));

        $response->assertRedirect(route('pegawai.dashboard'));
        $response->assertSessionHas('error');
    }
}
