<?php

namespace App\Exceptions;

use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Exceptions\Handler;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;
use RuntimeException;

use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;
use Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\HttpKernel\Exception\UnauthorizedHttpException;

use Throwable;
use Tymon\JWTAuth\Exceptions\JWTException;
use Tymon\JWTAuth\Exceptions\TokenExpiredException;
use Tymon\JWTAuth\Exceptions\TokenInvalidException;

class GlobalExceptionHandler extends Handler
{


    /**
     * Register the exception handling callbacks for the application.
     */
    public function register(): void
    {

//        $this->renderable(function (Throwable $e, $request) {
//            return $this->handleApiException($e);
//        });
    }

    public function render($request, Throwable $ex): Response
    {
        $this->handleApiException($ex);
        return parent::render($request, $ex);
    }

    protected function handleApiException(Throwable $ex): JsonResponse
    {
        $this->renderable(function ($request, MethodNotAllowedHttpException $ex) {
            return response()->json([
                "error" => $ex->getMessage()
            ], 405)->withHeaders([
                "Allow" => $ex->getHeaders()["Allow"] ?? "GET, POST, PUT, PATCH, DELETE"
            ]);
        });

        $this->renderable(function ($request, AuthenticationException $ex) {
            return response()->json([
                "error" => $ex->getMessage()
            ], 401);
        });

        $this->renderable(function ($request, UnauthorizedHttpException $ex) {
            return response()->json([
                "error" => $ex->getMessage()
            ], 403);
        });

        $this->renderable(function ($request, NotFoundHttpException $ex) {
            return response()->json([
                "error" => $ex->getMessage()
            ], 404);
        });

        $this->renderable(function ($request, BadRequestHttpException|ValidationException $ex) {
            return response()->json([
                "message" => $ex->getMessage(),
                "errors" => $ex?->errors() ?? []
            ], 400);
        });

        $this->renderable(function ($request, JWTException|TokenInvalidException|TokenExpiredException $ex) {
            return response()->json([
                "error" => $ex->getMessage()
            ], 401);
        });
//
//        // Handle HTTP method exceptions
////        if ($ex instanceof MethodNotAllowedHttpException) {
////            return response()->json([
////                'error' => 'Method not allowed',
////                'allowed_methods' => $ex->getHeaders()['Allow'] ?? 'GET, POST, PUT, PATCH, DELETE',
////            ], 405);
////        }
//
//        if ($ex instanceof NotFoundHttpException) {
//            return response()->json([
//                'error' => 'Endpoint not found',
//            ], 404);
//        }
//
//        if ($ex instanceof RuntimeException) {
//            return response()->json([
//                'error' => $ex->getMessage(),
//            ], 404);
//        }
//
//        if ($ex instanceof ValidationException) {
//            return response()->json([
//                'errors' => [...$ex->errors()],
//            ], 400);
//        }
//
//        if ($ex instanceof UnauthorizedHttpException) {
//            return response()->json([
//                "error" => $ex->getMessage(),
//            ], 403);
//        }
//
//        if ($ex instanceof AuthenticationException) {
//            return response()->json([
//                "error" => $ex->getMessage(),
//            ], 401);
//        }
//
//        // Handle JWT exceptions
//        if ($ex instanceof TokenExpiredException) {
//            return response()->json([
//                'error' => 'Token expired',
//            ], 401);
//        }
//
//        if ($ex instanceof TokenInvalidException) {
//            return response()->json([
//                'error' => 'Token invalid',
//            ], 401);
//        }
//
//        if ($ex instanceof JWTException) {
//            return response()->json([
//                'error' => 'Token not provided',
//            ], 401);
//        }

        // Default fallback
        return response()->json([
            'error' => config('app.debug') ? $ex->getMessage() : 'Server Error',
        ], 500);
    }
}
