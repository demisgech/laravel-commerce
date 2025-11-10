<?php


namespace App\Helpers;


use Symfony\Component\HttpFoundation\Cookie;

trait CookieHelper
{
    protected function createRefreshTokenCookie(string $refreshToken, int $minutes): Cookie
    {
        $config = config('jwt.cookie');

        return cookie(
            $config['name'],
            $refreshToken,
            $minutes,
            $config['path'],
            $config['domain'],
            $config['secure'],
            $config['http_only'],
            false,
            $config['same_site']
        );
    }

    protected function expireRefreshTokenCookie(): Cookie
    {
        $config = config('jwt.cookie');

        return cookie(
            $config['name'],
            '',
            0,
            $config['path'],
            $config['domain'],
            $config['secure'],
            $config['http_only'],
            false,
            $config['same_site']
        );
    }
}
