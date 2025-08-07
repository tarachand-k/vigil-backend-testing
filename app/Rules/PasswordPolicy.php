<?php

namespace App\Rules;

use App\Services\PasswordService;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class PasswordPolicy implements ValidationRule
{
    /**
     * Create a new rule instance.
     */
    public function __construct(
        private readonly PasswordService $passwordService
    ) {}

    /**
     * Run the validation rule.
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void {
        if (!$this->passwordService->passwordMeetsRequirements($value)) {
            $settings = $this->passwordService->getPasswordPolicySettings();

            $requirements = [
                "Minimum {$settings['min_password_length']} characters",
            ];

            if ($settings['require_uppercase']) {
                $requirements[] = 'at least one uppercase letter';
            }

            if ($settings['require_lowercase']) {
                $requirements[] = 'at least one lowercase letter';
            }

            if ($settings['require_number']) {
                $requirements[] = 'at least one number';
            }

            if ($settings['require_special_char']) {
                $requirements[] = 'at least one special character';
            }

            $fail('The password must meet the following requirements: '.implode(', ', $requirements));
        }
    }
}
