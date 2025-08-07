<?php

namespace Database\Seeders;

use App\Models\SystemSetting;
use App\Models\User;
use Illuminate\Database\Seeder;

class SystemSettingsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get the first Super Admin to assign as creator if not already passed
        $superAdmin = User::where('role', 'super_admin')->first();
        
        if (!$superAdmin) {
            $this->command->error('Cannot seed system settings: No super admin found');
            return;
        }

        // Password policy settings
        $passwordPolicySettings = [
            'password_expiry_days' => [
                'value' => json_encode(45),
                'description' => 'Number of days after which a password expires',
                'type' => 'password_policy',
            ],
            'password_history_count' => [
                'value' => json_encode(3),
                'description' => 'Number of previous passwords that cannot be reused',
                'type' => 'password_policy',
            ],
            'min_password_length' => [
                'value' => json_encode(8),
                'description' => 'Minimum password length',
                'type' => 'password_policy',
            ],
            // 'require_uppercase' => [
            //     'value' => json_encode(true),
            //     'description' => 'Require at least one uppercase letter',
            //     'type' => 'password_policy',
            // ],
            // 'require_lowercase' => [
            //     'value' => json_encode(true),
            //     'description' => 'Require at least one lowercase letter',
            //     'type' => 'password_policy',
            // ],
            // 'require_number' => [
            //     'value' => json_encode(true),
            //     'description' => 'Require at least one number',
            //     'type' => 'password_policy',
            // ],
            // 'require_special_char' => [
            //     'value' => json_encode(true),
            //     'description' => 'Require at least one special character',
            //     'type' => 'password_policy',
            // ],
        ];

        // Other system settings
        $otherSettings = [
            'app_name' => [
                'value' => 'Vigil Frontend',
                'description' => 'Application name',
                'type' => 'system',
            ],
            'company_name' => [
                'value' => 'Vigil Tech',
                'description' => 'Company name',
                'type' => 'system',
            ],
            'contact_email' => [
                'value' => 'support@vigiltech.com',
                'description' => 'Support contact email',
                'type' => 'system',
            ],
        ];

        $allSettings = array_merge($passwordPolicySettings, $otherSettings);

        foreach ($allSettings as $key => $setting) {
            SystemSetting::updateOrCreate(
                ['key' => $key, 'type' => $setting['type']],
                [
                    'value' => $setting['value'],
                    'description' => $setting['description'],
                    'created_by' => $superAdmin->id,
                ]
            );
        }

        $this->command->info('System settings seeded successfully');
    }
} 