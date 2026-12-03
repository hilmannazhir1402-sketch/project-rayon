<?php

namespace Database\Factories;

use App\Models\JadwalPiket;
use App\Models\Student;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<JadwalPiket>
 */
class JadwalPiketFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'student_id' => Student::factory(),
            'hari' => fake()->randomElement(['senin', 'selasa', 'rabu', 'kamis', 'jumat']),
            'area_tanggung_jawab' => fake()->randomElement([
                'ruang kelas',
                'koridor',
                'toilet',
                'lapangan',
                'peralatan kebersihan',
            ]),
        ];
    }
}
