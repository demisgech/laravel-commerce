<?php

namespace App\Exceptions;

use App\Exceptions\Contracts\ApiException;
use Tymon\JWTAuth\Exceptions\JWTException as BaseJWTException;

class JWTException extends BaseJWTException implements ApiException
{

    public function getStatusCode(): int
    {
        return 401;
    }

    public function getErrorMessage(): string
    {
        return "Unauthorized";
    }
}
