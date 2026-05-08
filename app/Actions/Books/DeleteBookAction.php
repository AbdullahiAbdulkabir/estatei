<?php

namespace App\Actions\Books;

use App\Models\Book;

class DeleteBookAction
{
    public function __invoke(Book $book): string
    {
        $name = $book->name;
        $book->delete();

        return $name;
    }
}
