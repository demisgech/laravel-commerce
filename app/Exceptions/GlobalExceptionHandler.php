<?php

namespace App\Exceptions;

use App\Exceptions\Contracts\ApiException;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Exceptions\Handler;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Throwable;

class GlobalExceptionHandler extends Handler
{
    /**
     * A list of the exception types that are not reported.
     */
    protected $dontReport = [
        //
    ];

    /**
     * Register the exception handling callbacks for the application.
     */
    public function register(): void
    {
        $this->renderable(function (Throwable $e, $request) {
            return $this->handleApiException($e);
        });
    }

    /**
     * Handle API exceptions globally and format JSON responses.
     */
    protected function handleApiException(Throwable $ex): JsonResponse
    {
        $status = $this->getStatusCodeFor($ex);
        $errorMessage = $this->getMessageFor($ex);

        $response = ['message' => $errorMessage];

        if ($ex instanceof ValidationException) {
            $response['errors'] = $ex->errors();
        }
//         Include error details only in debug mode
        if (config('app.debug')) {
            $response['exception'] = class_basename($ex);
            $response['trace'] = $ex->getTraceAsString();
        }
//        unset($response['exception'], $response['trace']);

        return response()->json($response, $status);
    }

    /**
     * Get an appropriate HTTP status code for the given exception.
     */
    protected function getStatusCodeFor(Throwable $e): int
    {
        // If exception has a getStatusCode method (custom exceptions)
        if (method_exists($e, 'getStatusCode')) {
            return $e->getStatusCode();
        }

        if ($e instanceof ApiException) {
            return $e->getStatusCode();
        }

        return match (true) {
            $e instanceof ValidationException => 422,
            $e instanceof ModelNotFoundException => 404,
            $e instanceof AuthenticationException => 401,
            $e instanceof AuthorizationException => 403,
            $e instanceof HttpException => $e->getStatusCode(),
            default => 500,
        };
    }

    protected function getMessageFor(Throwable $e): string
    {
        if ($e instanceof ApiException) {
            return $e->getErrorMessage();
        }
        // If exception has a message, use it
        if (!empty($e->getMessage())) {
            return $e->getMessage();
        }

        return match (true) {
            $e instanceof ValidationException => 'Validation failed',
            $e instanceof ModelNotFoundException => 'Resource not found',
            $e instanceof AuthenticationException => 'Unauthenticated',
            $e instanceof AuthorizationException => 'Unauthorized action',
            $e instanceof HttpException => $e->getMessage() ?: 'HTTP error occurred',
            default => 'Internal server error',
        };
    }

    /**
     * Override the default behavior for unauthenticated requests.
     */
    protected function unauthenticated($request, AuthenticationException $ex): JsonResponse
    {
        return $this->handleApiException($ex);
    }

    /**
     * Override validation exception response to avoid redirects.
     */
    protected function invalidJson($request, ValidationException $ex): JsonResponse
    {
        return $this->handleApiException($ex);
    }

    /**
     * Override default redirect behavior for validation failures (non-JSON).
     */
    protected function invalid($request, ValidationException $ex): JsonResponse
    {
        return $this->handleApiException($ex);
    }
}
