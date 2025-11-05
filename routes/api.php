<?php

use App\Http\Controllers\Api\ActivityLogController;
use App\Http\Controllers\Api\AppTypeController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CertificateController;
use App\Http\Controllers\Api\ClientApplicationController;
use App\Http\Controllers\Api\ClientController;
use App\Http\Controllers\Api\CommandController;
use App\Http\Controllers\Api\FileScanController;
use App\Http\Controllers\Api\LicenseController;
use App\Http\Controllers\Api\ServerController;
use App\Http\Controllers\Api\ServerPairController;
use App\Http\Controllers\Api\ServerPortController;
use App\Http\Controllers\Api\ServerTypeController;
use App\Http\Controllers\Api\ServiceController;
use App\Http\Controllers\Api\SystemSettingController;
use App\Http\Controllers\Api\UserController;
use Illuminate\Support\Facades\Route;

// API Version 1 routes
Route::prefix('v1')->group(function () {
    // Public routes
    Route::post('login', [AuthController::class, 'login']);
    Route::post('forgot-password', [AuthController::class, 'forgotPassword']);
    Route::post('reset-password', [AuthController::class, 'resetPassword']);

    // Protected routes
    Route::middleware('auth:sanctum')->group(function () {
        // Auth routes
        Route::post('logout', [AuthController::class, 'logout']);
        Route::get('me', [AuthController::class, 'me']);

        // Change password route - exclude from password expiry check
        Route::post('change-password', [AuthController::class, 'changePassword'])->name('api.change-password');

        // Apply password expiry check to all other routes
        Route::middleware('password.expiry')->group(function () {
            // User management
            Route::apiResource('users', UserController::class);
            Route::post('users/{user}/toggle-status', [UserController::class, 'toggleStatus']);
            Route::post('users/{user}/reset-password', [UserController::class, 'resetPassword']);

            // Client management
            Route::apiResource('clients', ClientController::class);
            Route::post('clients/{client}/toggle-status', [ClientController::class, 'toggleStatus']);

            // Nested License management
            Route::apiResource('clients.licenses', LicenseController::class);
            Route::apiResource('clients.certificates', CertificateController::class);

            Route::apiResource('client-applications', ClientApplicationController::class);
            Route::post('client-applications/{client_application}/toggle-status', [ClientApplicationController::class, 'toggleStatus']);

            // License validation (can remain top-level or be moved if specific context is always needed)
            Route::post('licenses/validate', [LicenseController::class, 'validate']);

            // Server Type management
            Route::apiResource('server-types', ServerTypeController::class);
            Route::post('server-types/{server_type}/toggle-status', [ServerTypeController::class, 'toggleStatus']);

            // App Type management
            Route::apiResource('app-types', AppTypeController::class);
            Route::post('app-types/{app_type}/toggle-status', [AppTypeController::class, 'toggleStatus']);

            // Server management
            Route::apiResource('servers', ServerController::class);
            Route::get('pairable-servers', [ServerController::class, 'getPairableServers']);

            // Server Pair management
            Route::apiResource('server-pairs', ServerPairController::class);

            // Nested resources under servers
            Route::apiResource('servers.ports', ServerPortController::class)->parameters([
                'ports' => 'port'
            ]);
            Route::apiResource('servers.file-scans', FileScanController::class)->parameters([
                'file-scans' => 'fileScan'
            ]);
            Route::apiResource('servers.services', ServiceController::class);

            // System Settings (Super Admin only)
            Route::prefix('system-settings')->group(function () {
                Route::get('/', [SystemSettingController::class, 'index']);
                Route::get('/{system_setting}', [SystemSettingController::class, 'show']);
                Route::put('/{system_setting}', [SystemSettingController::class, 'update']);

                // Password Policy routes
                // Route::get('/password-policy/settings', [SystemSettingController::class, 'getPasswordPolicy']);
                // Route::put('/password-policy/settings', [SystemSettingController::class, 'updatePasswordPolicy']);
            });

            Route::get("/activity-logs", ActivityLogController::class);
        });
    });
});

Route::post("commands", CommandController::class);
