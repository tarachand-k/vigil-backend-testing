<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AuthService
{
    public function __construct(
        private readonly PasswordService $passwordService,
        private readonly ActivityLogService $activityLogService
    ) {}

    /**
     * Attempt to authenticate a user.
     */
    public function attemptLogin(string $email, string $password): User {
        $user = User::where('email', $email)->first();

        if (!$user || !Hash::check($password, $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['The provided credentials are incorrect.'],
            ]);
        }

        if (!$user->is_active) {
            throw ValidationException::withMessages([
                'email' => ['Your account is inactive.'],
            ]);
        }

        // Check if password is expired
        if ($this->passwordService->isPasswordExpired($user)) {
            throw ValidationException::withMessages([
                'password_expired' => true,
                'message' => 'Your password has expired. Please change your password.',
                'user_id' => $user->id,
            ])->status(403);
        }

        // Update last login
        $user->last_login_at = now();
        $user->save();

        // Log activity
        $this->activityLogService->log('login', 'user', $user->id);

        return $user;
    }

    /**
     * Logout a user by revoking their tokens.
     */
    public function logout(User $user): void {
        // Revoke all tokens
        $user->tokens()->delete();

        // Log activity
        $this->activityLogService->log('logout', 'user', $user->id);
    }

    /**
     * Change a user's password.
     */
    public function changePassword(User $user, string $currentPassword, string $newPassword): void {
        // Verify current password
        if (!Hash::check($currentPassword, $user->password)) {
            throw ValidationException::withMessages([
                'current_password' => ['The current password is incorrect.'],
            ]);
        }

        // Check if password is in history
        if ($this->passwordService->isPasswordInHistory($user, $newPassword)) {
            throw ValidationException::withMessages([
                'new_password' => ['This password has been used recently. Please choose a different password.'],
            ]);
        }

        // Change password
        $this->passwordService->changePassword($user, $newPassword);

        // Log activity
        $this->activityLogService->log('password_change', 'user', $user->id);
    }

    /**
     * Send a password reset link to the user.
     */
    public function sendPasswordResetLink(string $email): void {
        $user = User::where('email', $email)->first();

        if (!$user) {
            // We don't want to reveal that the user doesn't exist for security reasons
            return;
        }

        if (!$user->is_active) {
            throw ValidationException::withMessages([
                'email' => ['This account is inactive. Please contact an administrator.'],
            ]);
        }

        // Send the password reset link
        Password::sendResetLink(['email' => $email]);

        // Log activity
        $this->activityLogService->log('password_reset_requested', 'user', $user->id);
    }

    /**
     * Reset a user's password using a token.
     */
    public function resetPassword(array $data): void {
        $status = Password::reset(
            $data,
            function (User $user, string $password) {
                // Validate new password against policy
                if (!$this->passwordService->passwordMeetsRequirements($password)) {
                    throw ValidationException::withMessages([
                        'password' => ['The password does not meet the system requirements.'],
                    ]);
                }

                // Reset the password
                $user->password = Hash::make($password);
                $user->password_changed_at = now();

                // Calculate new expiry date
                $expiryDays = $this->passwordService->getPasswordPolicySettings()['password_expiry_days'];
                $user->password_expires_at = now()->addDays($expiryDays);

                $user->setRememberToken(Str::random(60));
                $user->save();

                // Add to password history
                $this->passwordService->addToPasswordHistory($user, $password);

                // Fire event
                event(new PasswordReset($user));

                // Log activity
                $this->activityLogService->log('password_reset', 'user', $user->id);
            }
        );

        if ($status !== Password::PASSWORD_RESET) {
            throw ValidationException::withMessages([
                'email' => [__($status)],
            ]);
        }
    }

    /**
     * Get current user's profile information.
     */
    public function getCurrentUser(User $user): User {
        return $user->load(['client']);
    }
}
