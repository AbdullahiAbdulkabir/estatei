<?php

namespace App\Actions\Books;

use App\Models\Book;
use Illuminate\Database\Eloquent\Collection;

class ListBooksAction
{
    public function __invoke(array $filters): Collection
    {
        return Book::query()
            ->filter($filters)
            ->orderBy('id')
            ->get();
    }
}
