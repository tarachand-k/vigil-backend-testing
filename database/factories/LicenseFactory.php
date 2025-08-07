<?php

namespace Database\Factories;

use App\Models\Client;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\License>
 */
class LicenseFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array {
        return [
            'client_id' => function () {
                return Client::factory()->create()->id;
            },
            'license_key' => strtoupper(Str::random(16)),
            'start_date' => fake()->dateTimeBetween('-1 month', 'now'),
            'end_date' => fake()->dateTimeBetween('+1 month', '+1 year'),
            'is_valid' => true,
            'created_by' => function () {
                return User::factory()->superAdmin()->create()->id;
            },
        ];
    }

    /**
     * Indicate that the license is invalid.
     */
    public function invalid(): static {
        return $this->state(fn(array $attributes) => [
            'is_valid' => false,
        ]);
    }

    /**
     * Indicate that the license is expired.
     */
    public function expired(): static {
        return $this->state(fn(array $attributes) => [
            'start_date' => fake()->dateTimeBetween('-1 year', '-6 months'),
            'end_date' => fake()->dateTimeBetween('-5 months', '-1 day'),
        ]);
    }
}
