<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserService
{
    public function __construct(
        private readonly PasswordService $passwordService,
        private readonly ActivityLogService $activityLogService,
        private readonly MailService $mailService
    ) {}

    public function create(array $data): User {
        // Always generate a random temporary password
        $temporaryPassword = Str::password(12);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($temporaryPassword),
            'role' => $data['role'],
            'client_id' => $data['client_id'],
            'is_active' => $data['is_active'] ?? true,
            'created_by' => auth()->id(),
            'password_changed_at' => now(),
            'password_change_required' => true, // Mark that password change is required on first login
        ]);

        $this->passwordService->addToPasswordHistory($user, $temporaryPassword);

        // Always send welcome email with temporary credentials
        $this->mailService->sendTemporaryPassword($user, $temporaryPassword);

        // Log creation
        $this->activityLogService->log(
            'create',
            'user',
            $user->id,
            [
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role
            ]
        );

        return $user;
    }

    public function delete(User $user): bool {
        if ($user->id === auth()->id()) {
            throw new \Exception('Cannot delete your own account.');
        }

        // Log deletion
        $this->activityLogService->log(
            'delete',
            'user',
            $user->id,
            [
                'name' => $user->name,
                'email' => $user->email
            ]
        );

        return $user->delete();
    }

    public function toggleStatus(User $user): User {
        if ($user->id === auth()->id()) {
            throw new \Exception('Cannot change your own account status.');
        }

        $oldStatus = $user->is_active;
        $user->update(['is_active' => !$user->is_active]);

        $this->activityLogService->log(
            'update',
            'user',
            $user->id,
            [
                'action' => 'status_toggle',
                'old_status' => $oldStatus ? 'active' : 'inactive',
                'new_status' => $user->is_active ? 'active' : 'inactive'
            ]
        );

        return $user;
    }

    public function update(User $user, array $data): User {
        $oldData = [
            'name' => $user->name,
            'email' => $user->email,
            'role' => $user->role,
            'client_id' => $user->client_id,
            'is_active' => $user->is_active
        ];

        $user->update($data);

        $newData = [
            'name' => $user->name,
            'email' => $user->email,
            'role' => $user->role,
            'client_id' => $user->client_id,
            'is_active' => $user->is_active
        ];

        // Log update
        $this->activityLogService->log(
            'update',
            'user',
            $user->id,
            [
                'old' => $oldData,
                'new' => $newData
            ]
        );

        return $user;
    }

    /**
     * Reset a user's password and send them a temporary password
     */
    public function resetPassword(User $user): void {
        // Generate a random temporary password
        $temporaryPassword = Str::password(12);

        // Update the user's password
        $user->password = Hash::make($temporaryPassword);
        $user->password_changed_at = now();
        $user->password_change_required = true; // Mark that password change is required
        $user->save();

        // Add to password history
        $this->passwordService->addToPasswordHistory($user, $temporaryPassword);

        // Send the temporary password to the user
        $this->mailService->sendTemporaryPassword($user, $temporaryPassword, false); // false = not a new user

        // Log the action
        $this->activityLogService->log(
            'reset_password',
            'user',
            $user->id,
            ['action' => 'password_reset']
        );
    }
}
