<?php

namespace Database\Factories;

use App\Models\AppType;
use App\Models\Client;
use App\Models\ServerType;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Server>
 */
class ServerFactory extends Factory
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
            'hostname' => fake()->unique()->domainWord().'-'.fake()->randomNumber(3),
            'ip_address' => fake()->ipv4(),
            'role' => fake()->randomElement(['DC', 'DR', 'STANDALONE']),
            'app_type_id' => function () {
                return AppType::factory()->create()->id;
            },
            'comment' => fake()->sentence(),
            'owner_name' => fake()->name(),
            'owner_mobile' => fake()->phoneNumber(),
            'owner_email' => fake()->email(),
            'server_type_id' => function () {
                return ServerType::factory()->create()->id;
            },
            'created_by' => function () {
                return User::factory()->admin()->create()->id;
            },
        ];
    }

    /**
     * Set server as datacenter (DC) role.
     */
    public function dc(): static {
        return $this->state(fn(array $attributes) => [
            'role' => 'DC',
        ]);
    }

    /**
     * Set server as disaster recovery (DR) role.
     */
    public function dr(): static {
        return $this->state(fn(array $attributes) => [
            'role' => 'DR',
        ]);
    }

    /**
     * Set server as standalone role.
     */
    public function standalone(): static {
        return $this->state(fn(array $attributes) => [
            'role' => 'STANDALONE',
        ]);
    }
}
