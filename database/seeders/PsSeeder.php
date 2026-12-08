<?php

namespace Database\Seeders;

use App\Models\Ps;
use App\Models\Rayon;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PsSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Jalankan data awal database.
     */
    public function run(): void
    {
        $rayon = Rayon::query()->where('nama_rayon', 'Cicurug 8')->firstOrFail();
        $psUser = User::query()->where('username', 'ps')->first();

        Ps::query()->updateOrCreate(
            ['nama' => 'Hilman Nazhir', 'rayon_id' => $rayon->id],
            [
                'user_id' => $psUser?->id,
                'nomor_hp' => '081234567800',
            ]
        );

        Ps::query()->updateOrCreate(
            ['nama' => 'Shinta Oktavia', 'rayon_id' => $rayon->id],
            [
                'user_id' => null,
                'nomor_hp' => '081234567810',
            ]
        );
    }
}
