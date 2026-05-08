<?php

namespace App\Actions\Books;

use App\Models\Book;

class UpdateBookAction
{
    public function __invoke(Book $book, array $attributes): array
    {
        $originalName = $book->name;

        $book->update($attributes);
        $book->refresh();

        return [
            'book' => $book,
            'original_name' => $originalName,
        ];
    }
}
