<?php

namespace Database\Factories;

use App\Models\Server;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Service>
 */
class ServiceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array {
        return [
            'server_id' => function () {
                return Server::factory()->create()->id;
            },
            'name' => fake()->randomElement([
                'nginx',
                'apache2',
                'mysql',
                'postgresql',
                'redis',
                'mongodb',
                'tomcat',
                'jboss',
                'oracle',
                'ssh',
                'cron',
                'syslog'
            ]),
            'type' => fake()->randomElement(['systemd', 'supervised']),
            'description' => fake()->sentence(),
            'created_by' => function () {
                return User::factory()->admin()->create()->id;
            },
        ];
    }

    /**
     * Set service type to systemd
     */
    public function systemd(): static {
        return $this->state(fn(array $attributes) => [
            'type' => 'systemd',
        ]);
    }

    /**
     * Set service type to supervised
     */
    public function supervised(): static {
        return $this->state(fn(array $attributes) => [
            'type' => 'supervised',
        ]);
    }

    /**
     * Set service to a database service
     */
    public function database(): static {
        return $this->state(fn(array $attributes) => [
            'name' => fake()->randomElement(['mysql', 'postgresql', 'oracle', 'mongodb']),
        ]);
    }

    /**
     * Set service to a web server
     */
    public function webServer(): static {
        return $this->state(fn(array $attributes) => [
            'name' => fake()->randomElement(['nginx', 'apache2', 'tomcat', 'jboss']),
        ]);
    }
}
