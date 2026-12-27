<?php

use App\Http\Middleware\EnsureRole;
use App\Http\Middleware\SecurityHeaders;
use App\Modules\CMS\Http\Middleware\RedirectMiddleware;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Support\Facades\Route;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
        then: function () {
            Route::middleware('web')->group(base_path('routes/exam.php'));
            Route::middleware('web')->group(base_path('routes/tools.php'));
            Route::middleware('web')->group(base_path('routes/modules.php'));
            Route::middleware(['web', 'auth'])->prefix('account')->name('account.')->group(base_path('routes/user.php'));
            Route::middleware(['web', 'auth', 'role:super_admin,admin,content_editor,exam_verifier,moderator'])->prefix('admin')->name('admin.')->group(base_path('routes/admin.php'));
            Route::middleware('web')->prefix('payment')->name('payment.')->group(base_path('routes/payment.php'));
        },
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->append(SecurityHeaders::class);
        $middleware->web(append: [RedirectMiddleware::class]);

        $middleware->alias([
            'role' => EnsureRole::class,
        ]);

        // Exclude raw provider webhook endpoints from CSRF verification;
        // raw cryptographic HMAC/signature verification happens inside WebhookController.
        $middleware->validateCsrfTokens(except: [
            'payment/webhook/*',
        ]);
    })
    ->withSchedule(function (Schedule $schedule) {
        $schedule->command('toolnest:cleanup-temp-files')->everyFifteenMinutes()->withoutOverlapping();
        $schedule->command('toolnest:check-preset-expiry')->dailyAt('02:30');
        $schedule->command('toolnest:content-review-reminders')->dailyAt('08:00');
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })
    ->create();
