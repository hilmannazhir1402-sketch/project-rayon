<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Isi data awal pada database aplikasi.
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
