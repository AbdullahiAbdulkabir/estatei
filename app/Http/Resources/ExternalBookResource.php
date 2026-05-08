<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ExternalBookResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'name' => data_get($this->resource, 'name'),
            'isbn' => data_get($this->resource, 'isbn'),
            'authors' => data_get($this->resource, 'authors', []),
            'number_of_pages' => data_get($this->resource, 'numberOfPages'),
            'publisher' => data_get($this->resource, 'publisher'),
            'country' => data_get($this->resource, 'country'),
            'release_date' => substr((string) data_get($this->resource, 'released'), 0, 10),
        ];
    }
}
