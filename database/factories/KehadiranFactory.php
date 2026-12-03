<?php

namespace Database\Factories;

use App\Models\Kehadiran;
use App\Models\Student;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Kehadiran>
 */
class KehadiranFactory extends Factory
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
            'tanggal' => fake()->date(),
            'status' => fake()->randomElement([
                Kehadiran::STATUS_HADIR,
                Kehadiran::STATUS_SAKIT,
                Kehadiran::STATUS_IZIN,
                Kehadiran::STATUS_ALPA,
            ]),
        ];
    }
}
