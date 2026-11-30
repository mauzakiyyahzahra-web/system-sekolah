<?php

namespace Database\Factories;

use App\Models\JadwalPelajaran;
use App\Models\Kelas;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<JadwalPelajaran>
 */
class JadwalPelajaranFactory extends Factory
{
    protected $model = JadwalPelajaran::class;

    public function definition(): array
    {
        return [
            'kelas_id' => Kelas::factory(),
            'guru_id' => User::factory()->state(['role' => 'guru']),
            'mata_pelajaran' => fake()->randomElement(['Matematika', 'Bahasa Indonesia', 'IPA', 'Bahasa Inggris']),
            'hari' => fake()->randomElement(['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat']),
            'jam_mulai' => '07:00',
            'jam_selesai' => '08:00',
        ];
    }
}
