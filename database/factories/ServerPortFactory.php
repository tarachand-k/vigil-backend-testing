<?php

namespace Database\Factories;

use App\Models\Server;
use App\Models\ServerPort;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ServerPort>
 */
class ServerPortFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'server_id' => function () {
                return Server::factory()->create()->id;
            },
            'port_number' => fake()->numberBetween(1, 65535),
            'port_type' => fake()->randomElement(['TCP', 'UDP', 'TCP/UDP']),
            'description' => fake()->sentence(),
            'created_by' => function () {
                return User::factory()->admin()->create()->id;
            },
        ];
    }

    /**
     * Set port type to TCP
     */
    public function tcp(): static
    {
        return $this->state(fn (array $attributes) => [
            'port_type' => 'TCP',
        ]);
    }

    /**
     * Set port type to UDP
     */
    public function udp(): static
    {
        return $this->state(fn (array $attributes) => [
            'port_type' => 'UDP',
        ]);
    }

    /**
     * Set port type to TCP/UDP
     */
    public function tcpUdp(): static
    {
        return $this->state(fn (array $attributes) => [
            'port_type' => 'TCP/UDP',
        ]);
    }
} 