<?php

namespace App\Exceptions;

use App\Exceptions\Contracts\ApiException;
use Tymon\JWTAuth\Exceptions\TokenExpiredException;

class JWTTokenExpiredException extends TokenExpiredException implements ApiException
{

    public function getStatusCode(): int
    {
        return 401;
    }

    public function getErrorMessage(): string
    {

        return "Token has expired";
    }
}
