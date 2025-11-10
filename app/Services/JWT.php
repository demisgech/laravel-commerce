<?php

namespace App\Services;

use Carbon\Carbon;

class JWT
{
    public function __construct(private array $claims)
    {
    }

    public function isExpired(): bool
    {
        $expiration = Carbon::createFromTimestamp($this->claims['exp']);
        return $expiration->isPast();
    }

    public function getUserId(): int
    {
        return (int)$this->claims['sub']; // Subject is user ID
    }

    public function getRole(): string
    {
        return $this->claims['role'] ?? 'user';
    }

    public function getName(): string
    {
        return $this->claims['name'] ?? '';
    }

    public function getEmail(): string
    {
        return $this->claims['email'] ?? '';
    }

    public function getIssuedAt(): Carbon
    {
        return Carbon::createFromTimestamp($this->claims['iat']);
    }

    public function getExpiration(): Carbon
    {
        return Carbon::createFromTimestamp($this->claims['exp']);
    }

    public function getClaims(): array
    {
        return $this->claims;
    }

    public function toArray(): array
    {
        return [
            'user' => [
                'id' => $this->getUserId(),
                'name' => $this->getName(),
                'email' => $this->getEmail(),
                'role' => $this->getRole(),
            ],
            'issued_at' => $this->getIssuedAt()->toISOString(),
            'expires_at' => $this->getExpiration()->toISOString(),
        ];
    }
}
