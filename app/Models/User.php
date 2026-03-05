<?php

namespace App\Models;

use App\Models\Traits\UserRelations;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Tymon\JWTAuth\Contracts\JWTSubject;

class User extends Authenticatable implements JWTSubject
{
    use HasFactory, Notifiable, UserRelations;

    protected $fillable = [
        'name',
        'email',
        'password',
        'refresh_token',
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'refresh_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
        ];
    }

    public function getJWTIdentifier(): mixed
    {
        return $this->getKey();
    }

    public function getJWTCustomClaims(): array
    {
        return [
            'name'  => $this->name,
            'email' => $this->email,
        ];
    }

    public function storeRefreshToken(string $plainToken): void
    {
        $this->update(['refresh_token' => hash('sha256', $plainToken)]);
    }

    public function verifyRefreshToken(string $plainToken): bool
    {
        return $this->refresh_token !== null
            && hash_equals($this->refresh_token, hash('sha256', $plainToken));
    }

    public function revokeRefreshToken(): void
    {
        $this->update(['refresh_token' => null]);
    }
}
