<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    /**
     * Password saat ini yang digunakan oleh factory.
     */
    protected static ?string $password;

    /**
     * Tentukan nilai bawaan model.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'username' => fake()->unique()->userName(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'role' => User::ROLE_SISWA,
            'remember_token' => Str::random(10),
        ];
    }

    /**
     * Tandai bahwa alamat email model belum diverifikasi.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }

    /**
     * Tandai bahwa pengguna adalah administrator guru.
     */
    public function guru(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => User::ROLE_GURU,
        ]);
    }

    /**
     * Tandai bahwa pengguna adalah administrator siswa (ketua rayon).
     */
    public function ketua(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => User::ROLE_KETUA,
        ]);
    }

    /**
     * Alias kompatibel lama untuk role administrator guru.
     */
    public function admin(): static
    {
        return $this->guru();
    }

    /**
     * Tandai bahwa pengguna memiliki role PS (Pengurus Siswa).
     */
    public function ps(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => User::ROLE_PS,
        ]);
    }

    /**
     * Tandai bahwa pengguna memiliki role siswa.
     */
    public function siswa(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => User::ROLE_SISWA,
        ]);
    }
}
