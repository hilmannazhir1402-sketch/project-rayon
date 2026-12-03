<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            RayonSeeder::class,
            UserSeeder::class,
            StudentSeeder::class,
            PsSeeder::class,
            KehadiranSeeder::class,
            JadwalPiketSeeder::class,
            KasRayonSeeder::class,
            PengumumanSeeder::class,
        ]);
    }
}
