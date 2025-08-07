<?php

namespace App\Http\Middleware;

use App\Models\SystemSetting;
use App\Services\PasswordService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Symfony\Component\HttpFoundation\Response;

class CheckPasswordExpiry
{
    /**
     * Create a new middleware instance.
     */
    public function __construct(
        private readonly PasswordService $passwordService
    ) {}

    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user()) {
            // Skip check for change password route
            if ($request->routeIs('api.change-password')) {
                return $next($request);
            }
            
            // Check if password is expired using service
            if ($this->passwordService->isPasswordExpired($request->user())) {
                return response()->json([
                    'message' => 'Your password has expired. Please change your password to continue.',
                    'password_expired' => true,
                ], 403);
            }
        }
        
        return $next($request);
    }
} 