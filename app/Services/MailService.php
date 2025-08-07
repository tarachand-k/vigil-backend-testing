<?php

namespace App\Services;

use App\Mail\PasswordExpiryMail;
use App\Mail\TemporaryPasswordMail;
use App\Models\User;
use Illuminate\Support\Facades\Mail;

class MailService
{
    /**
     * Create a new instance of the service.
     */
    public function __construct(
        private readonly SystemSettingService $systemSettingService
    ) {}

    /**
     * Send a temporary password email to a user
     */
    public function sendTemporaryPassword(User $user, string $temporaryPassword, bool $isNewUser = true): void
    {
        Mail::to($user->email)
            ->send(new TemporaryPasswordMail($user, $temporaryPassword, $isNewUser));
    }

    /**
     * Send a password expiry notification email to a user
     */
    public function sendPasswordExpiryNotification(User $user, int $daysRemaining): void
    {
        Mail::to($user->email)
            ->send(new PasswordExpiryMail($user, $daysRemaining));
    }
    
    /**
     * Send password expiry notifications to all users whose passwords will expire soon
     */
    public function sendPasswordExpiryNotifications(int $daysBeforeNotification = 7): void
    {
        // Get all active users
        $users = User::where('is_active', true)->get();
        
        foreach ($users as $user) {
            // Skip users without a password_updated_at date
            if (!$user->password_updated_at) {
                continue;
            }
            
            // Get expiry days from settings
            $expiryDays = $this->systemSettingService->getPasswordPolicySettings()['password_expiry_days'];
            
            // Calculate days until expiry
            $expiryDate = $user->password_updated_at->addDays($expiryDays);
            $now = now();
            $daysRemaining = $now->diffInDays($expiryDate, false);
            
            // Send notification if password will expire soon
            if ($daysRemaining > 0 && $daysRemaining <= $daysBeforeNotification) {
                $this->sendPasswordExpiryNotification($user, $daysRemaining);
            }
        }
    }
} 