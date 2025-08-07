<?php

namespace Database\Factories;

use App\Models\ServerType;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ServerType>
 */
class ServerTypeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->randomElement(['Production', 'Development', 'Testing', 'Staging', 'QA']),
            'description' => fake()->sentence(),
            'is_active' => true,
            'created_by' => function () {
                return User::factory()->superAdmin()->create()->id;
            },
        ];
    }

    /**
     * Indicate that the server type is inactive.
     */
    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }
} 