<?php

namespace App\Http\Controllers\Api\V1\Books;

use App\Actions\Books\ShowBookAction;
use App\Http\Controllers\Controller;
use App\Http\Resources\BookResource;
use App\Models\Book;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;

class ShowBookController extends Controller
{
    public function __invoke(Book $book, ShowBookAction $action): JsonResponse
    {
        return ApiResponse::success(
            BookResource::make($action($book))->resolve(),
        );
    }
}
