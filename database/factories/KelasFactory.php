<?php

namespace Database\Factories;

use App\Models\Kelas;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Kelas>
 */
class KelasFactory extends Factory
{
    public function definition(): array
    {
        return [
            'tingkat' => fake()->randomElement(['VII', 'VIII', 'IX']),
            'rombel' => fake()->randomElement(['A', 'B', 'C']),
            'ruang' => fake()->randomElement(['201', '202', '203', '301', '302']),
            'jumlah_siswa' => fake()->numberBetween(25, 36),
            'wali_kelas_id' => User::factory()->state(['role' => 'guru']),
            'kehadiran_bulanan' => fake()->numberBetween(80, 99),
        ];
    }
}
