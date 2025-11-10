<?php

namespace App\Http\Controllers;

use App\Helpers\CookieHelper;
use App\Http\Requests\LoginRequest;
use App\Http\Resources\JWTResource;
use App\Http\Resources\UserResource;
use App\Models\User;
use App\Services\JWTService;
use Illuminate\Support\Facades\Auth;
use Tymon\JWTAuth\Facades\JWTAuth;

class AuthController extends Controller
{
    use CookieHelper;

    public function __construct(private readonly JWTService $jwtService)
    {
        $this->middleware("auth:api", ["except" => ["login", "refresh"]]);
    }

    public function login(LoginRequest $request)
    {
        $credentials = $request->validated();
        if (!Auth::attempt([...$credentials])) {
            return response()->json([
                "error" => "Invalid email or password"
            ], 401);
        }
        $user = auth()->user();
        $accessToken = $this->jwtService->generateAccessToken($user);
        $refreshToken = $this->jwtService->generateRefreshToken($user);

        return response()
            ->json(new JWTResource($accessToken))
            ->withCookie($this->createRefreshTokenCookie(
                $refreshToken, config("jwt.refresh_ttl")
            ));
    }

    public function me()
    {
        $jwt = $this->jwtService->getJWTFromRequest();
        if (!$jwt) {
            return response()->json([
                "error" => "Invalid token"
            ], 401);
        }
        $userId = $jwt->getUserId();
        $user = User::find($userId);
        if (!$user) {
            return response()->json([
                "error" => "User not found"
            ], 404);
        }
        return response()->json(new UserResource($user));
    }

    public function logout()
    {
        JWTAuth::invalidate(JWTAuth::getToken());

        // Additional: Add refresh token to blacklist if stored separately
        $refreshToken = request()->cookie(config('jwt.cookie.name'));
        if (!$refreshToken) {
            $this->jwtService->invalidateRefreshToken($refreshToken);
        }
        return response()
            ->json(['message' => 'Successfully logged out'])
            ->withCookie($this->expireRefreshTokenCookie());
    }

    public function refresh()
    {
        $refreshToken = request()->cookie(config("jwt.cookie.name"));
        if (!$refreshToken) {
            return response()->json([
                "error" => "Refresh token not found"
            ], 401);
        }
        $newAccessToken = $this->jwtService->refreshToken($refreshToken);
        if (is_null($newAccessToken)) {
            return response()->json([
                "error" => "Invalid token"
            ], 401);
        }

        return response()->json(new JWTResource($newAccessToken));
    }

}
