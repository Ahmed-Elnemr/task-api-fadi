<?php

namespace App\Http\Controllers\Api\V1\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RefreshRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Http\Resources\UserResource;
use App\Services\AuthService;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;

class AuthController extends Controller
{
    use ApiResponse;

    public function __construct(private readonly AuthService $authService) {}

    public function register(RegisterRequest $request): JsonResponse
    {
        $result = $this->authService->register($request->validated());

        return $this->success([
            'user'   => new UserResource($result['user']),
            'tokens' => $result['tokens'],
        ], 'Registration successful', 201);
    }

    public function login(LoginRequest $request): JsonResponse
    {
        $result = $this->authService->login($request->email, $request->password);

        return $result
            ? $this->success(['user' => new UserResource($result['user']), 'tokens' => $result['tokens']], 'Login successful')
            : $this->error('Invalid credentials', 401);
    }

    public function refresh(RefreshRequest $request): JsonResponse
    {
        $tokens = $this->authService->refresh($request->refresh_token);

        return $tokens
            ? $this->success($tokens, 'Token refreshed')
            : $this->error('Invalid or expired refresh token', 401);
    }

    public function logout(): JsonResponse
    {
        $this->authService->logout(auth('api')->user());

        return $this->success(null, 'Logged out successfully');
    }
}
