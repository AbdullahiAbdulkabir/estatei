<?php

namespace App\Actions\Books;

use App\Models\Book;

class CreateBookAction
{
    public function __invoke(array $attributes): Book
    {
        return Book::create($attributes);
    }
}
