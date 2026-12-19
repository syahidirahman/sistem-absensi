<?php

namespace Tests\Feature;

use App\Models\Attendance;
use App\Models\FaceEmbedding;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_toggle_active_requires_patch_and_updates_status(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
        $pegawai = User::factory()->create(['role' => 'pegawai', 'is_active' => true]);

        $this->actingAs($admin)
            ->get("/admin/pegawai/{$pegawai->id}/toggle-active")
            ->assertStatus(405);

        $this->actingAs($admin)
            ->patch(route('admin.pegawai.toggle-active', $pegawai->id))
            ->assertRedirect(route('admin.pegawai.index'));

        $this->assertFalse($pegawai->fresh()->is_active);
    }

    public function test_deleting_pegawai_cleans_up_stored_photos(): void
    {
        Storage::fake('public');

        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
        $pegawai = User::factory()->create([
            'role' => 'pegawai',
            'foto_profil' => 'profile_photos/p1.png',
        ]);

        Storage::disk('public')->put('profile_photos/p1.png', 'img');
        Storage::disk('public')->put('face_photos/f1.png', 'img');
        Storage::disk('public')->put('attendance_photos/in1.jpg', 'img');

        FaceEmbedding::create([
            'user_id' => $pegawai->id,
            'descriptor' => array_fill(0, 128, 0.1),
            'photo_path' => 'face_photos/f1.png',
        ]);

        Attendance::create([
            'user_id' => $pegawai->id,
            'attendance_date' => now()->toDateString(),
            'check_in_time' => now(),
            'photo_in' => 'attendance_photos/in1.jpg',
            'face_verified' => true,
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.pegawai.destroy', $pegawai->id))
            ->assertRedirect(route('admin.pegawai.index'));

        Storage::disk('public')->assertMissing('profile_photos/p1.png');
        Storage::disk('public')->assertMissing('face_photos/f1.png');
        Storage::disk('public')->assertMissing('attendance_photos/in1.jpg');
    }

    public function test_setting_update_rejects_overlapping_wfo_and_wfh_days(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);

        $response = $this->actingAs($admin)->put(route('admin.setting.update'), [
            'jam_masuk' => '08:00',
            'jam_pulang' => '16:00',
            'toleransi_keterlambatan' => 15,
            'radius_default' => 100,
            'office_latitude' => -3.3282,
            'office_longitude' => 114.587919,
            'wfo_days' => ['monday', 'tuesday'],
            'wfh_days' => ['tuesday', 'friday'],
        ]);

        $response->assertSessionHasErrors('wfo_days');
    }
}
