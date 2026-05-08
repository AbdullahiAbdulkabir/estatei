<?php

namespace App\Http\Controllers\Api\V1\Books;

use App\Actions\Books\CreateBookAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBookRequest;
use App\Http\Resources\CreatedBookResource;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;

class CreateBookController extends Controller
{
    public function __invoke(StoreBookRequest $request, CreateBookAction $action): JsonResponse
    {
        $book = $action($request->validated());

        return ApiResponse::created([
            'book' => CreatedBookResource::make($book)->resolve(),
        ]);
    }
}
