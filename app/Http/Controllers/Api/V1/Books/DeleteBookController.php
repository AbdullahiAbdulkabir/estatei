<?php

namespace App\Http\Controllers\Api\V1\Books;

use App\Actions\Books\DeleteBookAction;
use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;

class DeleteBookController extends Controller
{
    public function __invoke(Book $book, DeleteBookAction $action): JsonResponse
    {
        $name = $action($book);

        return ApiResponse::success(
            [],
            statusCode: 204,
            message: sprintf("The book '%s' was deleted successfully", $name),
        );
    }
}
