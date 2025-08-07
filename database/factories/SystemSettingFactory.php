<?php

namespace Database\Factories;

use App\Models\SystemSetting;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\SystemSetting>
 */
class SystemSettingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'key' => 'setting.' . fake()->unique()->word(),
            'value' => json_encode(fake()->word()),
            'description' => fake()->sentence(),
            'created_by' => function () {
                return User::factory()->superAdmin()->create()->id;
            },
        ];
    }

    /**
     * Configure this as a password policy setting
     */
    public function passwordPolicy(): static
    {
        $policyType = fake()->randomElement([
            'password_expiry_days',
            'password_history_count',
            'min_password_length',
            'require_uppercase',
            'require_lowercase',
            'require_number',
            'require_special_char'
        ]);
        
        $value = match ($policyType) {
            'password_expiry_days' => fake()->numberBetween(30, 90),
            'password_history_count' => fake()->numberBetween(3, 10),
            'min_password_length' => fake()->numberBetween(8, 16),
            default => fake()->boolean(),
        };

        return $this->state(fn (array $attributes) => [
            'key' => 'password_policy.' . $policyType,
            'value' => json_encode($value),
            'description' => 'Password policy setting for ' . $policyType,
        ]);
    }

    /**
     * Configure this as a system setting
     */
    public function systemSetting(): static
    {
        $settingType = fake()->randomElement([
            'app_name',
            'company_name',
            'contact_email',
            'backup_time',
            'backup_retention_days'
        ]);
        
        $value = match ($settingType) {
            'app_name' => 'Vigil Frontend',
            'company_name' => 'Vigil Tech',
            'contact_email' => fake()->companyEmail(),
            'backup_time' => '02:00',
            'backup_retention_days' => fake()->numberBetween(7, 90),
            default => fake()->word(),
        };

        return $this->state(fn (array $attributes) => [
            'key' => 'system.' . $settingType,
            'value' => json_encode($value),
            'description' => 'System setting for ' . $settingType,
        ]);
    }
} 