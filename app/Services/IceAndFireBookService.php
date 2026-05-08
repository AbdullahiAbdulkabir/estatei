<?php

namespace App\Services;

use Illuminate\Http\Client\Factory as HttpFactory;
use Illuminate\Support\Facades\Log;
use Throwable;

readonly class IceAndFireBookService
{
    public function __construct(
        private HttpFactory $http,
    ) {}

    public function searchByName(string $name): array
    {
        try {
            $response = $this->http
                ->baseUrl(config('services.ice_and_fire.base_url'))
                ->acceptJson()
                ->timeout(10)
                ->get('/books', ['name' => $name])
                ->throw();

            return $response->json() ?? [];
        } catch (Throwable $throwable) {
            Log::warning('Ice and Fire API request failed.', [
                'message' => $throwable->getMessage(),
            ]);

            return [];
        }
    }
}
