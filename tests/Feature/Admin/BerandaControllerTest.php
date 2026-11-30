<?php

namespace Tests\Feature\Admin;

use App\Models\CatatanAbsensi;
use App\Models\JadwalPelajaran;
use App\Models\Kelas;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class BerandaControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_dashboard_uses_current_attendance_and_schedules(): void
    {
        $this->travelTo(now()->setDate(2026, 11, 30)->setTime(8, 0));

        $admin = User::factory()->create(['name' => 'Admin Sekolah', 'role' => 'admin']);
        $guru = User::factory()->create(['name' => 'Guru Aktif', 'role' => 'guru', 'is_active' => true]);
        $kelas = Kelas::query()->create([
            'tingkat' => 'VII',
            'rombel' => 'A',
            'ruang' => '101',
            'jumlah_siswa' => 30,
            'wali_kelas_id' => $guru->id,
            'kehadiran_bulanan' => 95,
        ]);
        JadwalPelajaran::query()->create([
            'kelas_id' => $kelas->id,
            'guru_id' => $guru->id,
            'mata_pelajaran' => 'Matematika',
            'hari' => 'Senin',
            'jam_mulai' => '09:00',
            'jam_selesai' => '10:00',
        ]);
        CatatanAbsensi::query()->create([
            'user_id' => $guru->id,
            'attendance_date' => today(),
            'checked_in_at' => now(),
            'status' => 'hadir',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.beranda'));

        $response->assertOk()
            ->assertSee('SENIN, 30 NOVEMBER 2026')
            ->assertSee('Selamat pagi, Admin Sekolah.')
            ->assertSee('Matematika')
            ->assertSee('09.00 – 10.00')
            ->assertSee('100%')
            ->assertSee('1 guru hadir')
            ->assertDontSee('Pak Andi');
        $this->assertSame(7, substr_count($response->getContent(), 'chart-bar'));
    }

    public function test_guru_cannot_open_admin_monitoring_dashboard(): void
    {
        $guru = User::factory()->create(['role' => 'guru', 'is_active' => true]);

        $this->actingAs($guru)
            ->get(route('admin.beranda'))
            ->assertForbidden();
    }
}
