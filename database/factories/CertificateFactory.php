<?php

namespace Database\Factories;

use App\Models\Certificate;
use App\Models\Client;
use App\Models\Server;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

class CertificateFactory extends Factory
{
    protected $model = Certificate::class;

    public function definition(): array {
        return [
            'certificate_path' => $this->faker->word(),
            'expiry_date' => Carbon::now(),
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),

            'client_id' => Client::factory(),
            'server_id' => Server::factory(),
            'created_by' => User::factory(),
        ];
    }
}
