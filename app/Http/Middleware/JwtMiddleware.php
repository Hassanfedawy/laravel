<?php

namespace App\Http\Middleware;

use Closure;
use Exception;
use Tymon\JWTAuth\Facades\JWTAuth;
use Tymon\JWTAuth\Exceptions\TokenInvalidException;
use Tymon\JWTAuth\Exceptions\TokenExpiredException;
use App\Helpers\ApiResponse;

class JwtMiddleware
{
    public function handle($request, Closure $next)
    {
        try {
            // Parse and authenticate the token
            JWTAuth::parseToken()->authenticate();
        } catch (TokenExpiredException $e) {
            return ApiResponse::error('Token expired', 401);
        } catch (TokenInvalidException $e) {
            return ApiResponse::error('Invalid token', 401);
        } catch (Exception $e) {
            return ApiResponse::error('Token not found', 401);
        }

        return $next($request);
    }
}
