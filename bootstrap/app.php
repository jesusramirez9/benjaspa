<?php

use App\Http\Middleware\EnsureUserHasRole;
use App\Jobs\SendAppointmentReminders;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'role' => EnsureUserHasRole::class,
        ]);

        // Usuarias autenticadas que visitan /login o /register van a su área.
        $middleware->redirectUsersTo(fn (Request $request) => $request->user()?->homePath() ?? '/');

        // Cookie del popup de bienvenida escrita desde JavaScript.
        $middleware->encryptCookies(except: ['benya_coupon_closed']);
    })
    ->withSchedule(function (Schedule $schedule): void {
        $schedule->job(new SendAppointmentReminders)->hourly()->withoutOverlapping();
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
