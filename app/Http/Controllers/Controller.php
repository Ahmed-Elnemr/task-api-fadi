<?php

namespace App\Http\Controllers;

use App\Models\User;

abstract class Controller
{
    /**
     * Get the currently authenticated user via the API guard.
     */
    protected function authUser(): User
    {
        return auth('api')->user();
    }

    /**
     * Get the currently authenticated user's ID via the API guard.
     */
    protected function userId(): int
    {
        return auth('api')->id();
    }
}
