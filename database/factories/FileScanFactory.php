<?php

namespace Database\Factories;

use App\Models\FileScan;
use App\Models\Server;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\FileScan>
 */
class FileScanFactory extends Factory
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
            'path' => fake()->randomElement([
                '/var/log',
                '/opt/app',
                '/etc/nginx',
                '/usr/local/bin',
                '/home/admin',
                '/var/www/html',
                '/tmp',
                '/etc/passwd',
                '/etc/shadow'
            ]),
            'is_excluded' => fake()->boolean(20), // 20% chance of being excluded
            'is_critical' => fake()->boolean(30), // 30% chance of being critical
            'description' => fake()->sentence(),
            'created_by' => function () {
                return User::factory()->admin()->create()->id;
            },
        ];
    }

    /**
     * Set file scan as excluded
     */
    public function excluded(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_excluded' => true,
        ]);
    }

    /**
     * Set file scan as critical
     */
    public function critical(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_critical' => true,
        ]);
    }

    /**
     * Set file scan path to a password-related path
     */
    public function passwordPath(): static
    {
        return $this->state(fn (array $attributes) => [
            'path' => fake()->randomElement([
                '/etc/passwd',
                '/etc/shadow',
                '/etc/security/password-auth',
                '/etc/pam.d/common-password'
            ]),
            'is_critical' => true,
        ]);
    }
} 