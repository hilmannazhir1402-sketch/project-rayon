<?php

namespace Database\Seeders;

use App\Models\Rayon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RayonSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Rayon::query()->updateOrCreate(
            ['nama_rayon' => 'Cicurug 8'],
            []
        );

        Rayon::query()->where('nama_rayon', '!=', 'Cicurug 8')->delete();
    }
}
