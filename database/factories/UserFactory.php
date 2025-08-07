<?php

namespace Database\Factories;

use App\Models\Client;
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
    public function definition(): array {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'phone' => fake()->phoneNumber(),
            'role' => fake()->randomElement(['admin', 'user']),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'password_changed_at' => now(),
            'password_expires_at' => now()->addDays(45),
            'last_login_at' => now(),
            'is_active' => true,
            'client_id' => function () {
                return Client::factory()->create()->id;
            },
            'remember_token' => Str::random(10),
        ];
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static {
        return $this->state(fn(array $attributes) => [
            'email_verified_at' => null,
        ]);
    }

    /**
     * Set the user role to super_admin
     */
    public function superAdmin(): static {
        return $this->state(fn(array $attributes) => [
            'role' => 'super_admin',
        ]);
    }

    /**
     * Set the user role to admin
     */
    public function admin(): static {
        return $this->state(fn(array $attributes) => [
            'role' => 'admin',
        ]);
    }

    /**
     * Set the user role to regular user
     */
    public function regularUser(): static {
        return $this->state(fn(array $attributes) => [
            'role' => 'user',
        ]);
    }

    /**
     * Indicate that the user is inactive.
     */
    public function inactive(): static {
        return $this->state(fn(array $attributes) => [
            'is_active' => false,
        ]);
    }
}
