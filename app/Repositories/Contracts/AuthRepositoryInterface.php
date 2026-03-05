<?php

namespace App\Repositories\Contracts;

use App\Models\User;

interface AuthRepositoryInterface
{
    public function createUser(array $data): User;

    public function findByEmail(string $email): ?User;

    public function updateRefreshToken(User $user, string $hashedToken): void;

    public function revokeRefreshToken(User $user): void;

    public function findByRefreshToken(string $hashedToken): ?User;
}
