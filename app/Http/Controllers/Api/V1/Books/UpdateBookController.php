<?php

namespace App\Http\Controllers\Api\V1\Books;

use App\Actions\Books\UpdateBookAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateBookRequest;
use App\Http\Resources\BookResource;
use App\Models\Book;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;

class UpdateBookController extends Controller
{
    public function __invoke(
        UpdateBookRequest $request,
        Book $book,
        UpdateBookAction $action
    ): JsonResponse {
        $result = $action($book, $request->validated());

        return ApiResponse::success(
            BookResource::make($result['book'])->resolve(),
            message: sprintf('The book %s was updated successfully', $result['original_name']),
        );
    }
}
