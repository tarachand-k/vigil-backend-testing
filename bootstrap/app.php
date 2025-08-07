<?php

use App\Http\Middleware\CheckPasswordExpiry;
use App\Http\Middleware\EnforceJsonResponse;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // Just register our custom middleware
        $middleware->prependToGroup('api', EnforceJsonResponse::class);
        $middleware->alias(['password.expiry' => CheckPasswordExpiry::class]);
    })
    ->withSchedule(function (Schedule $schedule) {
        // Send password expiry notifications every day at 8:00 AM
        $schedule->command('app:send-password-expiry-notifications')
            ->dailyAt('08:00')
            ->withoutOverlapping();

        // Database backup every day at 2:00 AM
        $schedule->command('backup:database')
            ->dailyAt('02:00')
            ->withoutOverlapping();
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
