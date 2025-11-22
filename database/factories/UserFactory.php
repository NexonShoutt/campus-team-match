<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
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
            'name' => fake()->name(),
            // Membuat NIM acak format H071...
            'nim' => 'H071' . fake()->unique()->numberBetween(211000, 241000),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            // Nomor WA format Indonesia
            'wa_number' => '628' . fake()->numberBetween(1000000000, 9999999999),
            'bio' => fake()->sentence(10), // Bio singkat
            'is_available' => fake()->boolean(80), // 80% user statusnya "Mencari Tim"
            'password' => '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', // password: password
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
}
