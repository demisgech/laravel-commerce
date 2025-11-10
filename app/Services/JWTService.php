<?php

namespace App\Services;

use App\Models\User;
use Exception;
use Tymon\JWTAuth\Exceptions\JWTException;
use Tymon\JWTAuth\Facades\JWTAuth;

class JWTService
{
    public function generateAccessToken(User $user): string
    {
        return $this->generateToken("refresh", $user, now()->addMinutes(config('jwt.ttl'))->timestamp);
    }

    public function generateRefreshToken(User $user): string
    {
        return $this->generateToken("refresh", $user, now()->addMinutes(config('jwt.refresh_ttl'))->timestamp);
    }

    private function generateToken(string $type, User $user, int $tokenExpiration): string
    {
        return JWTAuth::customClaims([
            "type" => $type,
            "name" => $user->first_name,
            "email" => $user->email,
            "role" => "user",
            "exp" => $tokenExpiration,
        ])->fromUser($user);
    }

    /**
     * Parse token and return JWT value object
     */
    public function parseToken(string $token): ?JWT
    {
        try {
            $payload = JWTAuth::setToken($token)->getPayload();
            $claims = $payload->toArray();

            return new JWT($claims);

        } catch (Exception $e) {
            return null;
        }
    }

    /**
     * Get JWT from current request
     */
    public function getJWTFromRequest(): ?JWT
    {
        try {
            $token = JWTAuth::getToken();
            if (!$token) {
                return null;
            }

            return $this->parseToken((string)$token);
        } catch (Exception $e) {
            return null;
        }
    }

    public function refreshToken(string $token): ?string
    {
        try {
            $jwt = $this->validateToken($token);
            if (!$jwt || $jwt->getClaims()['type'] !== 'refresh') {
                return null;
            }

            $userId = $jwt->getUserId();
            $user = User::find($userId);

            if (!$user) {
                return null;
            }

            return $this->generateAccessToken($user);

        } catch (Exception $e) {
            return null;
        }
    }

    /**
     * Validate token and return JWT object
     */
    public function validateToken(string $token): ?JWT
    {
        $jwt = $this->parseToken($token);

        if (!$jwt || $jwt->isExpired()) {
            return null;
        }

        return $jwt;
    }

    public function invalidateRefreshToken(string $refreshToken): void
    {
        try {
            // Store in cache or database for blacklisting
            cache()->put(
                "blacklisted_refresh_token" . hash("sha256", $refreshToken),
                true,
                now()->addMinutes(config('jwt.refresh_ttl'))// Keep in blacklist for refresh token lifetime
            );
        } catch (Exception $e) {
            \Log::error('Failed to blacklist refresh token: ' . $e->getMessage());
        }
    }
}

