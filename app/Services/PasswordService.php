<?php

namespace App\Services;

use App\Models\PasswordHistory;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;

class PasswordService
{
    /**
     * Create a new instance of the service.
     */
    public function __construct(
        private readonly SystemSettingService $systemSettingService
    ) {}

    /**
     * Check if the user's password is expired
     */
    public function isPasswordExpired(User $user): bool {
        // Get password expiry days from settings
        $expiryDays = $this->systemSettingService->getPasswordPolicySettings()['password_expiry_days'];

        // Use password_changed_at if available, otherwise use created_at
        $passwordChangedAt = $user->password_changed_at ?? $user->created_at;
        $expiryDate = Carbon::parse($passwordChangedAt)->addDays($expiryDays);

        return Carbon::now()->gte($expiryDate);
    }

    public function getPasswordPolicySettings(): array {
        return $this->systemSettingService->getPasswordPolicySettings();
    }

    /**
     * Change a user's password
     */
    public function changePassword(User $user, string $newPassword): bool {
        // Save old password to history
        $this->addToPasswordHistory($user);

        // Update user password
        $user->password = Hash::make($newPassword);
        $user->password_changed_at = now();
        $user->password_change_required = false; // Clear the password change required flag
        
        // Set password expiration date
        $expiryDays = $this->getPasswordPolicySettings()['password_expiry_days'];
        $user->password_expires_at = now()->addDays($expiryDays);
        
        $user->save();

        return true;
    }

    /**
     * Add current password to history
     */
    public function addToPasswordHistory(User $user, string $password = null): void {
        PasswordHistory::create([
            'user_id' => $user->id,
            'password' => $password ? Hash::make($password) : $user->password,
        ]);

        // Prune old password history - keep last 10 entries
        $oldPasswordCount = PasswordHistory::where('user_id', $user->id)->count();

        if ($oldPasswordCount > 10) {
            $oldestToKeep = PasswordHistory::where('user_id', $user->id)
                ->orderBy('created_at', 'desc')
                ->skip(10)
                ->take(1)
                ->first();

            if ($oldestToKeep) {
                PasswordHistory::where('user_id', $user->id)
                    ->where('created_at', '<', $oldestToKeep->created_at)
                    ->delete();
            }
        }
    }

    /**
     * Validate password against policy requirements
     */
    public function passwordMeetsRequirements(string $password): bool {
        // Get password policy settings
        $settings = $this->systemSettingService->getPasswordPolicySettings();

        $validations = [
            'min_length' => strlen($password) >= $settings['min_password_length'],
            'uppercase' => !$settings['require_uppercase'] || preg_match('/[A-Z]/', $password),
            'lowercase' => !$settings['require_lowercase'] || preg_match('/[a-z]/', $password),
            'number' => !$settings['require_number'] || preg_match('/[0-9]/', $password),
            'special_char' => !$settings['require_special_char'] || preg_match('/[^a-zA-Z0-9]/', $password),
        ];

        return !in_array(false, $validations, true);
    }

    /**
     * Check if password is in history
     */
    public function isPasswordInHistory(User $user, string $newPassword): bool {
        // Get password history count from settings
        $historyCount = $this->systemSettingService->getPasswordPolicySettings()['password_history_count'];

        // Get recent password history
        $recentPasswords = PasswordHistory::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->limit($historyCount)
            ->get();

        // Check if new password matches any in history
        foreach ($recentPasswords as $historyItem) {
            if (Hash::check($newPassword, $historyItem->password)) {
                return true;
            }
        }

        return false;
    }
}
