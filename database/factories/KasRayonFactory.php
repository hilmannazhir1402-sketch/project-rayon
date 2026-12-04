<?php

namespace Database\Factories;

use App\Models\KasRayon;
use App\Models\Rayon;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<KasRayon>
 */
class KasRayonFactory extends Factory
{
    /**
     * Tentukan nilai bawaan model.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'rayon_id' => Rayon::factory(),
            'tanggal' => fake()->date(),
            'keterangan' => fake()->sentence(),
            'jenis' => fake()->randomElement([KasRayon::JENIS_PEMASUKAN, KasRayon::JENIS_PENGELUARAN]),
            'nominal' => fake()->numberBetween(10000, 500000),
        ];
    }
}
