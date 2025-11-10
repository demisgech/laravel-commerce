<?php


namespace App\Http\Middleware;

use App\Services\JWTService;
use Closure;
use Illuminate\Http\Request;

class JWTAuthorizationMiddleware
{
    public function __construct(private JWTService $jwtService) {}

    public function handle(Request $request, Closure $next, string $role = null)
    {
        $jwt = $this->jwtService->getJWTFromRequest();

        if (!$jwt) {
            return response()->json(['error' => 'Invalid token'], 401);
        }

        if ($jwt->isExpired()) {
            return response()->json(['error' => 'Token expired'], 401);
        }

        // Role-based authorization
        if ($role && $jwt->getRole() !== $role) {
            return response()->json(['error' => 'Insufficient permissions'], 403);
        }

        // Add user data to request for easy access
        $request->attributes->set('jwt_user', $jwt->toArray()['user']);

        return $next($request);
    }
}
