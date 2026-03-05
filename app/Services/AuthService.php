<?php

namespace App\Services;

use App\Models\User;
use App\Repositories\Contracts\AuthRepositoryInterface;
use Illuminate\Support\Str;
use Tymon\JWTAuth\Facades\JWTAuth;

class AuthService
{
    public function __construct(
        private readonly AuthRepositoryInterface $authRepository
    ) {}

    public function register(array $data): array
    {
        $user = $this->authRepository->createUser([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'password' => $data['password'],
        ]);

        $accessToken  = JWTAuth::fromUser($user);
        $refreshToken = $this->issueRefreshToken($user);

        return [
            'user'   => $user,
            'tokens' => $this->buildTokenPayload($accessToken, $refreshToken),
        ];
    }

    public function login(string $email, string $password): ?array
    {
        $token = auth('api')->attempt(['email' => $email, 'password' => $password]);

        if (!$token) {
            return null;
        }

        $user         = auth('api')->user();
        $refreshToken = $this->issueRefreshToken($user);

        return [
            'user'   => $user,
            'tokens' => $this->buildTokenPayload($token, $refreshToken),
        ];
    }

    public function refresh(string $plainRefreshToken): ?array
    {
        $hashed = hash('sha256', $plainRefreshToken);
        $user   = $this->authRepository->findByRefreshToken($hashed);

        if (!$user) {
            return null;
        }

        $accessToken = JWTAuth::fromUser($user);
        $newRefresh  = $this->issueRefreshToken($user);

        return $this->buildTokenPayload($accessToken, $newRefresh);
    }

    public function logout(User $user): void
    {
        $this->authRepository->revokeRefreshToken($user);

        try {
            JWTAuth::invalidate(JWTAuth::getToken());
        } catch (\Exception) {
            //TODO: token already invalid or expired — still revoke refresh token
        }
    }

    private function issueRefreshToken(User $user): string
    {
        $plain  = Str::random(64);
        $hashed = hash('sha256', $plain);

        $this->authRepository->updateRefreshToken($user, $hashed);

        return $plain;
    }

    private function buildTokenPayload(string $accessToken, string $refreshToken): array
    {
        return [
            'access_token'  => $accessToken,
            'refresh_token' => $refreshToken,
            'token_type'    => 'bearer',
            'expires_in'    => config('jwt.ttl') * 60,
        ];
    }
}
