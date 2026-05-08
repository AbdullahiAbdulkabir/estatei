<?php

use App\Http\Controllers\Api\V1\Books\CreateBookController;
use App\Http\Controllers\Api\V1\Books\DeleteBookController;
use App\Http\Controllers\Api\V1\Books\ListBooksController;
use App\Http\Controllers\Api\V1\Books\ShowBookController;
use App\Http\Controllers\Api\V1\Books\UpdateBookController;
use App\Http\Controllers\Api\V1\SearchExternalBooksController;
use Illuminate\Support\Facades\Route;

Route::get('/external-books', SearchExternalBooksController::class);

Route::prefix('v1')->group(function (): void {
    Route::get('books', ListBooksController::class);
    Route::post('books', CreateBookController::class);
    Route::get('books/{book}', ShowBookController::class);
    Route::patch('books/{book}', UpdateBookController::class);
    Route::delete('books/{book}', DeleteBookController::class);
    Route::post('books/{book}/delete', DeleteBookController::class);
});
