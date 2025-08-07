<?php

namespace App\Services;

use App\Models\SystemSetting;
use App\Models\User;

class SystemSettingService
{
    /**
     * Create a new instance of the service.
     */
    public function __construct(
        private readonly ActivityLogService $activityLogService
    ) {}

    /**
     * Update a system setting
     */
    public function update(SystemSetting $setting, array $data, User $user): SystemSetting
    {
        $oldValue = $setting->value;
        
        $setting->update([
            'value' => $data['value'],
            'description' => $data['description'] ?? $setting->description,
        ]);

        // Log activity using ActivityLogService
        $this->activityLogService->log(
            'update',
            'system_setting',
            $setting->id,
            [
                'old_value' => $oldValue,
                'new_value' => $setting->value,
            ]
        );

        return $setting;
    }

    /**
     * Get password policy settings
     */
    public function getPasswordPolicySettings(): array
    {
        $defaultSettings = [
            'password_expiry_days' => 45,
            'password_history_count' => 3,
            'min_password_length' => 8,
            'require_uppercase' => true,
            'require_lowercase' => true,
            'require_number' => true,
            'require_special_char' => true,
        ];

        $settings = [];

        foreach ($defaultSettings as $key => $defaultValue) {
            $setting = SystemSetting::where('type', 'password_policy')
                                  ->where('key', $key)
                                  ->first();
            $settings[$key] = $setting ? json_decode($setting->value) : $defaultValue;
        }

        return $settings;
    }

    /**
     * Get a specific system setting by key and type
     */
    public function getSetting(string $key, string $type = null, $default = null)
    {
        $query = SystemSetting::where('key', $key);
        
        if ($type) {
            $query->where('type', $type);
        }
        
        $setting = $query->first();
        return $setting ? json_decode($setting->value) : $default;
    }

    /**
     * Update password policy settings
     */
    public function updatePasswordPolicy(array $data, User $user): void
    {
        $validKeys = [
            'password_expiry_days',
            'password_history_count',
            'min_password_length',
            'require_uppercase',
            'require_lowercase',
            'require_number',
            'require_special_char',
        ];

        foreach ($data as $key => $value) {
            if (in_array($key, $validKeys)) {
                $setting = SystemSetting::where('type', 'password_policy')
                                      ->where('key', $key)
                                      ->first();
                
                if ($setting) {
                    $this->update($setting, [
                        'value' => json_encode($value),
                    ], $user);
                } else {
                    $newSetting = SystemSetting::create([
                        'key' => $key,
                        'type' => 'password_policy',
                        'value' => json_encode($value),
                        'description' => 'Password policy setting for ' . $key,
                        'created_by' => $user->id,
                    ]);
                    
                    // Log activity for new setting
                    $this->activityLogService->log(
                        'create',
                        'system_setting',
                        $newSetting->id,
                        [
                            'type' => 'password_policy',
                            'key' => $key,
                            'value' => json_encode($value)
                        ]
                    );
                }
            }
        }

        // Log the entire policy update as a single event
        $this->activityLogService->log(
            'update',
            'password_policy',
            null,
            [
                'policy_data' => $data,
            ]
        );
    }
} 