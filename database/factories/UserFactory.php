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
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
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
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }

    /**
     * Indicate that the user is the teacher administrator.
     */
    public function guru(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => User::ROLE_GURU,
        ]);
    }

    /**
     * Indicate that the user is the student administrator (rayon chairman).
     */
    public function ketua(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => User::ROLE_KETUA,
        ]);
    }

    /**
     * Backwards-compatible alias for the teacher administrator role.
     */
    public function admin(): static
    {
        return $this->guru();
    }

    /**
     * Indicate that the user has the PS (Pengurus Student) role.
     */
    public function ps(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => User::ROLE_PS,
        ]);
    }

    /**
     * Indicate that the user has the siswa role.
     */
    public function siswa(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => User::ROLE_SISWA,
        ]);
    }
}
