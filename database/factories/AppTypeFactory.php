<?php

namespace Database\Factories;

use App\Models\AppType;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\AppType>
 */
class AppTypeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->randomElement(['Oracle', 'JBoss', 'PostgreSQL', 'Web']),
            'description' => fake()->sentence(),
            'is_active' => true,
            'created_by' => function () {
                return User::factory()->superAdmin()->create()->id;
            },
        ];
    }

    /**
     * Indicate that the app type is inactive.
     */
    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }
} 