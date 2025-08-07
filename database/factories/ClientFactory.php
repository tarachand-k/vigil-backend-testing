<?php

namespace Database\Factories;

use App\Models\Client;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Client>
 */
class ClientFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array {
        return [
            'name' => fake()->company(),
            'description' => fake()->paragraph(1),
            'is_active' => true,
            'created_by' => function () {
                return User::factory()->create(['role' => 'super_admin'])->id;
            },
        ];
    }

    /**
     * Indicate that the client is inactive.
     */
    public function inactive(): static {
        return $this->state(fn(array $attributes) => [
            'is_active' => false,
        ]);
    }
}
