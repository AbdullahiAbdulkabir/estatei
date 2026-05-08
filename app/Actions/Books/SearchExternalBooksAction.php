<?php

namespace App\Actions\Books;

use App\Services\IceAndFireBookService;

class SearchExternalBooksAction
{
    public function __construct(
        private readonly IceAndFireBookService $iceAndFireBookService,
    ) {}

    public function __invoke(string $name): array
    {
        return $this->iceAndFireBookService->searchByName($name);
    }
}
