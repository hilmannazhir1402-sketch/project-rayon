<?php

namespace Database\Factories;

use App\Models\Rayon;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Rayon>
 */
class RayonFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nama_rayon' => 'Cicurug '.fake()->unique()->numberBetween(1, 12),
        ];
    }
}
