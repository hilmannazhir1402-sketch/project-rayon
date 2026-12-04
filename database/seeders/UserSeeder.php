<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Jalankan data awal database.
     */
    public function run(): void
    {
        // Pertahankan hanya dua akun yang diwajibkan.
        User::query()->whereIn('username', ['admin', 'guru', 'siswa'])->delete();

        User::query()->updateOrCreate(
            ['username' => 'ketua'],
            [
                'email' => 'ketua@cicurug8.sch.id',
                'password' => 'password',
                'role' => User::ROLE_KETUA,
            ]
        );

        User::query()->updateOrCreate(
            ['username' => 'ps'],
            [
                'email' => 'ps@cicurug8.sch.id',
                'password' => 'password',
                'role' => User::ROLE_PS,
            ]
        );
    }
}
