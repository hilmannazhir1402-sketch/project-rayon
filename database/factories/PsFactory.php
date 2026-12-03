<?php

namespace Database\Factories;

use App\Models\Ps;
use App\Models\Rayon;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Ps>
 */
class PsFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory()->ps(),
            'rayon_id' => Rayon::factory(),
            'nama' => fake()->name(),
            'nomor_hp' => fake()->numerify('08##########'),
        ];
    }
}
