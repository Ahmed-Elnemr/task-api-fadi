<?php

namespace App\Repositories;

use App\Models\User;
use App\Repositories\Contracts\AuthRepositoryInterface;

class AuthRepository implements AuthRepositoryInterface
{
    public function createUser(array $data): User
    {
        return User::create($data);
    }

    public function findByEmail(string $email): ?User
    {
        return User::where('email', $email)->first();
    }

    public function updateRefreshToken(User $user, string $hashedToken): void
    {
        $user->update(['refresh_token' => $hashedToken]);
    }

    public function revokeRefreshToken(User $user): void
    {
        $user->update(['refresh_token' => null]);
    }

    public function findByRefreshToken(string $hashedToken): ?User
    {
        return User::where('refresh_token', $hashedToken)->first();
    }
}
