<?php

namespace App\Http\Middleware;

use App\Traits\ApiResponse;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Tymon\JWTAuth\Exceptions\TokenExpiredException;
use Tymon\JWTAuth\Facades\JWTAuth;

class JwtMiddleware
{
    use ApiResponse;

    public function handle(Request $request, Closure $next): Response
    {
        try {
            JWTAuth::parseToken()->authenticate();
            auth()->shouldUse('api');
        } catch (TokenExpiredException) {
            return $this->error('Token expired', 401);
        } catch (\Exception) {
            return $this->error('Unauthenticated', 401);
        }

        return $next($request);
    }
}
