<?php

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
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'auth.jwt' => \App\Http\Middleware\JwtMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //TODO: catch all unhandled API exceptions and return consistent JSON
        $exceptions->render(function (\Throwable $e, \Illuminate\Http\Request $request) {
            if (! $request->is('api/*')) {
                return null;
            }

            $status  = 500;
            $message = config('app.debug') ? $e->getMessage() : 'Server error';

            if ($e instanceof \Tymon\JWTAuth\Exceptions\TokenExpiredException) {
                return response()->json(['status' => false, 'message' => 'Token expired'], 401);
            }

            if ($e instanceof \Tymon\JWTAuth\Exceptions\JWTException) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            if ($e instanceof \Illuminate\Validation\ValidationException) {
                return response()->json(['status' => false, 'message' => 'Validation failed', 'errors' => $e->errors()], 422);
            }

            if ($e instanceof \Illuminate\Auth\AuthenticationException) {
                return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
            }

            if ($e instanceof \Symfony\Component\HttpKernel\Exception\NotFoundHttpException) {
                return response()->json(['status' => false, 'message' => 'Resource not found'], 404);
            }

            if ($e instanceof \Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException) {
                return response()->json(['status' => false, 'message' => 'Method not allowed'], 405);
            }

            return response()->json(['status' => false, 'message' => $message], $status);
        });
    })
    ->withProviders([
        \App\Providers\RepositoryServiceProvider::class,
    ])
    ->create();
