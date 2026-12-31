<?php

declare(strict_types=1);

use App\Database\PatientMySqlConnector;
use App\Http\Middleware\SecurityHeaders;
use App\Http\Middleware\SetLocale;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->append(SecurityHeaders::class);
        $middleware->alias(['locale' => SetLocale::class]);
        $middleware->trustHosts(at: fn (): array => ['^(.+\.)?'.preg_quote((string) parse_url((string) config('app.url'), PHP_URL_HOST)).'$'], subdomains: false);
        $middleware->authenticateSessions();
        $middleware->preventRequestForgery(except: ['webhooks/*']);
        $middleware->redirectUsersTo('/account');
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->dontFlash(['current_password', 'password', 'password_confirmation']);
        // "Come back in a minute" tells search engines more than "this page is broken"
        $exceptions->render(fn (QueryException $e): ?Response => PatientMySqlConnector::refused($e) ? response()->view('errors.503', status: 503, headers: ['Retry-After' => '60']) : null);
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
