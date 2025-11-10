<?php

namespace App\Exceptions;

use App\Exceptions\Contracts\ApiException;
use Tymon\JWTAuth\Exceptions\TokenInvalidException;

class JWTTokenInvalidException extends TokenInvalidException implements ApiException
{
    public function getStatusCode(): int
    {
        return 401;
    }

    public function getErrorMessage(): string
    {

        return "Invalid Token";
    }
}
