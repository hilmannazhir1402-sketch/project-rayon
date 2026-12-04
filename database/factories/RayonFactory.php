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
     * Tentukan nilai bawaan model.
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
