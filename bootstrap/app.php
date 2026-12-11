<?php

use App\Console\Commands\MigrateSqliteToMysql;
use App\Console\Commands\SendDatabaseBackup;
use App\Http\Middleware\EnsureSensitiveSettingsAccess;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withCommands([
        SendDatabaseBackup::class,
        MigrateSqliteToMysql::class,
    ])
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->trustProxies(at: '*');

        $middleware->alias([
            'sensitive.settings' => EnsureSensitiveSettingsAccess::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (Throwable $e, Request $request) {
            if ($request->expectsJson() || $request->is('api/*')) {
                return null;
            }

            // Biarkan Laravel menangani alur auth, validasi, dan respons kustomnya sendiri.
            if ($e instanceof AuthenticationException || $e instanceof HttpResponseException || $e instanceof ValidationException) {
                return null;
            }

            $status = $e instanceof HttpExceptionInterface ? $e->getStatusCode() : 500;
            $view = view()->exists("errors.{$status}") ? "errors.{$status}" : 'errors.500';

            return response()->view($view, [
                'status' => $status,
                'exception' => $e,
            ], $status, $e instanceof HttpExceptionInterface ? $e->getHeaders() : []);
        });
    })->create();
