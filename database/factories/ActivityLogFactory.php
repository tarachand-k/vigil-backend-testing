<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ActivityLog>
 */
class ActivityLogFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array {
        $user = User::factory()->create();

        return [
            'user_id' => $user->id,
            'client_id' => $user->client_id,
            'action' => fake()->randomElement(['create', 'update', 'delete', 'login', 'logout']),
            'entity_type' => fake()->randomElement([
                'user', 'server', 'server_pair', 'server_port', 'service', 'file_scan'
            ]),
            'entity_id' => fake()->randomNumber(3),
            'details' => json_encode([
                'message' => fake()->sentence(),
                'date' => now()->toDateTimeString(),
            ]),
            'ip_address' => fake()->ipv4(),
            'created_at' => fake()->dateTimeBetween('-1 month', 'now'),
        ];
    }

    /**
     * Configure activity log for create action
     */
    public function create(): static {
        return $this->state(fn(array $attributes) => [
            'action' => 'create',
            'details' => json_encode([
                'message' => 'Created new record',
                'date' => now()->toDateTimeString(),
            ]),
        ]);
    }

    /**
     * Configure activity log for update action
     */
    public function update(): static {
        return $this->state(fn(array $attributes) => [
            'action' => 'update',
            'details' => json_encode([
                'message' => 'Updated record',
                'old' => ['name' => fake()->word()],
                'new' => ['name' => fake()->word()],
                'date' => now()->toDateTimeString(),
            ]),
        ]);
    }

    /**
     * Configure activity log for delete action
     */
    public function delete(): static {
        return $this->state(fn(array $attributes) => [
            'action' => 'delete',
            'details' => json_encode([
                'message' => 'Deleted record',
                'date' => now()->toDateTimeString(),
            ]),
        ]);
    }

    /**
     * Configure activity log for login action
     */
    public function login(): static {
        return $this->state(fn(array $attributes) => [
            'action' => 'login',
            'entity_type' => 'user',
            'details' => json_encode([
                'message' => 'User logged in',
                'date' => now()->toDateTimeString(),
                'browser' => fake()->userAgent(),
            ]),
        ]);
    }
}
