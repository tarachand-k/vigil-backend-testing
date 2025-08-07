<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\ForgotPasswordRequest;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\ResetPasswordRequest;
use App\Http\Resources\UserResource;
use App\Services\AuthService;
use App\Services\PasswordService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function __construct(
        private readonly AuthService $authService,
        private readonly PasswordService $passwordService
    ) {}

    public function login(LoginRequest $request): JsonResponse {
        try {
            $user = $this->authService->attemptLogin($request->email, $request->password);

            // Create token
            $token = $user->createToken('auth-token')->plainTextToken;

            return $this->respondAuthenticated(
                token: $token,
                message: 'Login successful.',
                data: new UserResource($user)
            );
        } catch (ValidationException $e) {
            // Check if it's a password expiry exception
            if (isset($e->validator->failed()['password_expired'])) {
                return $this->apiResponse(
                    [
                        'success' => false,
                        'message' => 'Your password has expired. Please change your password.',
                        'data' => [
                            'requires_password_change' => true,
                            'user_id' => $e->validator->failed()['user_id'] ?? null,
                        ]
                    ],
                    403
                );
            }

            throw $e;
        }
    }

    public function logout(): JsonResponse {
        $user = Auth::user();
        $this->authService->logout($user);

        return $this->respondSuccess('Logged out successfully.');
    }

    public function changePassword(Request $request): JsonResponse {
        $request->validate([
            'current_password' => ['required', 'string'],
            'password' => [
                'required', 'string', 'confirmed', new \App\Rules\PasswordPolicy($this->passwordService)
            ],
        ]);

        $user = Auth::user();
        $this->authService->changePassword($user, $request->current_password, $request->password);

        return $this->respondSuccess('Password changed successfully.');
    }

    public function forgotPassword(ForgotPasswordRequest $request): JsonResponse {
        $this->authService->sendPasswordResetLink($request->email);

        return $this->respondSuccess('Password reset link sent to your email if the address exists in our system.');
    }

    public function resetPassword(ResetPasswordRequest $request): JsonResponse {
        $this->authService->resetPassword($request->validated());

        return $this->respondSuccess('Password has been reset successfully.');
    }

    public function me(): JsonResponse {
        $user = $this->authService->getCurrentUser(Auth::user());

        return $this->respondWithResource(new UserResource($user));
    }
}
