<?php

namespace App\Exceptions;

use App\Traits\ApiResponse;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Throwable;

class Handler extends ExceptionHandler
{
    use ApiResponse;

    protected $dontReport = [];

    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    public function register(): void
    {
        $this->reportable(function (Throwable $e) {
            //
        });
    }

    public function render($request, Throwable $e): JsonResponse|\Illuminate\Http\Response
    {
        if ($request->expectsJson() || $request->is('api/*')) {
            if ($e instanceof ValidationException) {
                return $this->error(
                    'Validation failed',
                    422,
                    $e->errors()
                );
            }

            if ($e instanceof AuthenticationException) {
                return $this->error('Unauthenticated', 401);
            }

            if ($e instanceof NotFoundHttpException) {
                return $this->error('Resource not found', 404);
            }

            if (config('app.debug')) {
                return $this->error($e->getMessage(), 500);
            }

            return $this->error('Server error', 500);
        }

        return parent::render($request, $e);
    }
}
