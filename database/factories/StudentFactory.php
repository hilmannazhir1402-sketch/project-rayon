<?php

namespace Database\Factories;

use App\Models\Rayon;
use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Student>
 */
class StudentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory()->siswa(),
            'rayon_id' => Rayon::factory(),
            'nis' => fake()->unique()->numerify('##########'),
            'nama' => fake()->name(),
            'kelas' => fake()->randomElement(['10', '11', '12']),
            'rombel' => fake()->randomElement(['PPLG', 'TJKT', 'DKV', 'TBSM', 'MPLB']),
            'nomor_hp' => fake()->numerify('08##########'),
            'tanggal' => fake()->dateTimeBetween('-15 years', '-10 years')->format('Y-m-d'),
        ];
    }
}
