<?php

namespace App\Actions\Books;

use App\Models\Book;

class ShowBookAction
{
    public function __invoke(Book $book): Book
    {
        return $book;
    }
}
