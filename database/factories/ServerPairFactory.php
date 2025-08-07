<?php

namespace Database\Factories;

use App\Models\Client;
use App\Models\Server;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ServerPair>
 */
class ServerPairFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array {
        $client = Client::factory()->create();
        $dcServer = Server::factory()->create([
            'client_id' => $client->id,
            'role' => 'DC'
        ]);
        $drServer = Server::factory()->create([
            'client_id' => $client->id,
            'role' => 'DR'
        ]);

        return [
            'client_id' => $client->id,
            'dc_server_id' => $dcServer->id,
            'dr_server_id' => $drServer->id,
            'ports_diff_enabled' => fake()->boolean(),
            'filescan_diff_enabled' => fake()->boolean(),
            'services_diff_enabled' => fake()->boolean(),
            'created_by' => function () use ($client) {
                return User::factory()->admin()->create([
                    'client_id' => $client->id
                ])->id;
            },
        ];
    }

    /**
     * Enable all diff configurations
     */
    public function withAllDiffs(): static {
        return $this->state(fn(array $attributes) => [
            'ports_diff_enabled' => true,
            'filescan_diff_enabled' => true,
            'services_diff_enabled' => true,
        ]);
    }

    /**
     * Disable all diff configurations
     */
    public function withNoDiffs(): static {
        return $this->state(fn(array $attributes) => [
            'ports_diff_enabled' => false,
            'filescan_diff_enabled' => false,
            'services_diff_enabled' => false,
        ]);
    }
}
