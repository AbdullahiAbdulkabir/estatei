<?php

namespace App\Http\Controllers\Api\V1\Books;

use App\Actions\Books\ListBooksAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\IndexBookRequest;
use App\Http\Resources\BookResource;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;

class ListBooksController extends Controller
{
    public function __invoke(IndexBookRequest $request, ListBooksAction $action): JsonResponse
    {
        $books = $action($request->validated());

        return ApiResponse::success(BookResource::collection($books)->resolve());
    }
}
