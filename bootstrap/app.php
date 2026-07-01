<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {

    })
    ->withExceptions(function (Exceptions $exceptions): void {

        $exceptions->render(function (Throwable $e, $request) {

            if (! $request->expectsJson()) {
                return null;
            }

            // Validation Error
            if ($e instanceof ValidationException) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Validation Failed',
                    'errors'  => $e->errors(),
                ], 422);
            }

            // HTTP Exception (404, 403, etc.)
            if ($e instanceof HttpExceptionInterface) {
                return response()->json([
                    'status'  => false,
                    'message' => $e->getMessage() ?: 'Request Failed',
                ], $e->getStatusCode());
            }

            // Other Exception
            return response()->json([
                'status'  => false,
                'message' => config('app.debug')
                    ? $e->getMessage()
                    : 'Something went wrong.',
            ], 500);
        });

    })
    ->create();