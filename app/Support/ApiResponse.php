<?php

namespace App\Support;

use Illuminate\Http\JsonResponse;

class ApiResponse
{
    public static function success(
        array $data,
        int $statusCode = 200,
        ?string $message = null,
        ?int $httpStatus = null,
    ): JsonResponse {
        $payload = [
            'status_code' => $statusCode,
            'status' => 'success',
        ];

        if ($message !== null) {
            $payload['message'] = $message;
        }

        $payload['data'] = $data;

        return response()->json($payload, $httpStatus ?? ($statusCode === 204 ? 200 : $statusCode));
    }

    public static function created(array $data): JsonResponse
    {
        return self::success($data, statusCode: 201);
    }

    public static function externalBooksNotFound(): JsonResponse
    {
        return response()->json([
            'status_code' => 404,
            'Status' => 'not found',
            'data' => [],
        ], 404);
    }
}
