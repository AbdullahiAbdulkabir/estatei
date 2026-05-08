<?php

namespace App\Http\Controllers\Api\V1;

use App\Actions\Books\SearchExternalBooksAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\ExternalBookIndexRequest;
use App\Http\Resources\ExternalBookResource;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;

class SearchExternalBooksController extends Controller
{
    public function __invoke(
        ExternalBookIndexRequest $request,
        SearchExternalBooksAction $action
    ): JsonResponse {
        $books = $action($request->validated('name'));

        if ($books === []) {
            return ApiResponse::externalBooksNotFound();
        }

        return ApiResponse::success(
            ExternalBookResource::collection(collect($books))->resolve(),
        );
    }
}
