<?php

namespace App\Http\Responses;

use Illuminate\Http\JsonResponse;

class ApiResponse
{
    public static function success($data = null, $message = 'Success', $status = 200): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $data,
        ], $status);
    }

    public static function error($message = 'Error occurred', $status = 400, $errors = null): JsonResponse
    {
        $response = [
            'success' => false,
            'message' => $message,
        ];

        if ($errors !== null) {
            $response['errors'] = $errors;
        }

        return response()->json($response, $status);
    }

    public static function notFound($message = 'Resource not found'): JsonResponse
    {
        return self::error($message, 404);
    }

    public static function unauthorized($message = 'Unauthorized access'): JsonResponse
    {
        return self::error($message, 401);
    }

    public static function forbidden($message = 'Access forbidden'): JsonResponse
    {
        return self::error($message, 403);
    }

    public static function validationError($errors, $message = 'Validation failed'): JsonResponse
    {
        return self::error($message, 422, $errors);
    }

    public static function serverError($message = 'Internal server error'): JsonResponse
    {
        return self::error($message, 500);
    }
}
