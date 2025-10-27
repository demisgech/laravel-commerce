<?php

namespace App\Exceptions;

use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Exceptions\Handler;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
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
            if ($request->expectsJson()) {
                return $this->handleApiException($e);
            }
        });
    }

    /**
     * Handle API exceptions globally and format JSON responses.
     */
    protected function handleApiException(Throwable $e): JsonResponse
    {
        $status = $this->getStatusCodeFor($e);
        $message = $this->getMessageFor($e);
        $errors = $this->getErrorsFor($e);

        $response = [
            'success' => false,
            'message' => $message,
        ];

        if (!empty($errors)) {
            $response['errors'] = $errors;
        }

        // Include error details only in debug mode
        if (config('app.debug')) {
            $response['exception'] = class_basename($e);
            $response['trace'] = $e->getTraceAsString();
        }

        return response()->json($response, $status);
    }

    /**
     * Get an appropriate HTTP status code for the given exception.
     */
    protected function getStatusCodeFor(Throwable $e): int
    {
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
     * Extract validation errors if available.
     */
    protected function getErrorsFor(Throwable $e): ?array
    {
        return $e instanceof ValidationException ? $e->errors() : null;
    }

    /**
     * Override the default behavior for unauthenticated requests.
     */
    protected function unauthenticated(
        $request,
        AuthenticationException $exception): Response|JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => 'Unauthenticated',
        ], 401);
    }

    /**
     * Override validation exception response to avoid redirects.
     */
    protected function invalidJson(
        $request,
        ValidationException $exception): JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => 'Validation failed',
            'errors' => $exception->errors(),
        ], 422);
    }

    /**
     * Override default redirect behavior for validation failures (non-JSON).
     */
    protected function invalid(
        $request,
        ValidationException $exception): Response|JsonResponse
    {
        if ($request->expectsJson()) {
            return $this->invalidJson($request, $exception);
        }

        // Force JSON for APIs — never redirect
        return response()->json([
            'success' => false,
            'message' => 'Validation failed',
            'errors' => $exception->errors(),
        ], 422);
    }
}
