<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class JWTResource extends JsonResource
{
    private int $expiresIn;

    public function __construct(string $resource, int $expiresIn = null)
    {
        parent::__construct($resource);
        $this->expiresIn = $expiresIn ?? config('jwt.ttl') * 60;
    }

    public function toArray(Request $request): array
    {
        return [
            "access_token" => $this->resource,
            "token_type" => "Bearer",
            "expires_in" => $this->expiresIn,
        ];
    }
}
