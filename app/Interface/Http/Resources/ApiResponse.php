<?php

namespace App\Interface\Http\Resources;

use Illuminate\Http\JsonResponse;

final class ApiResponse
{
    public static function success(mixed $data, int $status = 200, array $meta = []): JsonResponse
    {
        return response()->json([
            'data' => $data,
            'meta' => $meta,
        ], $status);
    }

    public static function message(string $message, int $status = 200): JsonResponse
    {
        return self::success(['message' => $message], $status);
    }
}
