<?php

namespace Tests\Feature;

use App\Models\Book;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class BookApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_returns_external_books_with_expected_shape(): void
    {
        Http::fake([
            'https://anapioficeandfire.com/api/books*' => Http::response([
                [
                    'name' => 'A Game of Thrones',
                    'isbn' => '978-0553103540',
                    'authors' => ['George R. R. Martin'],
                    'numberOfPages' => 694,
                    'publisher' => 'Bantam Books',
                    'country' => 'United States',
                    'released' => '1996-08-01T00:00:00',
                ],
            ]),
        ]);

        $response = $this->getJson('/api/external-books?name=A%20Game%20of%20Thrones');

        $response
            ->assertOk()
            ->assertExactJson([
                'status_code' => 200,
                'status' => 'success',
                'data' => [
                    [
                        'name' => 'A Game of Thrones',
                        'isbn' => '978-0553103540',
                        'authors' => ['George R. R. Martin'],
                        'number_of_pages' => 694,
                        'publisher' => 'Bantam Books',
                        'country' => 'United States',
                        'release_date' => '1996-08-01',
                    ],
                ],
            ]);
    }

    public function test_it_returns_not_found_when_external_books_are_missing(): void
    {
        Http::fake([
            'https://anapioficeandfire.com/api/books*' => Http::response([]),
        ]);

        $response = $this->getJson('/api/external-books?name=Unknown');

        $response
            ->assertNotFound()
            ->assertExactJson([
                'status_code' => 404,
                'Status' => 'not found',
                'data' => [],
            ]);
    }

    public function test_it_creates_a_book(): void
    {
        $payload = [
            'name' => 'My First Book',
            'isbn' => '123-3213243567',
            'authors' => ['John Doe'],
            'country' => 'United States',
            'number_of_pages' => 350,
            'publisher' => 'Acme Books',
            'release_date' => '2019-08-01',
        ];

        $response = $this->postJson('/api/v1/books', $payload);

        $response
            ->assertCreated()
            ->assertExactJson([
                'status_code' => 201,
                'status' => 'success',
                'data' => [
                    'book' => $payload,
                ],
            ]);

        $this->assertDatabaseHas('books', [
            'name' => 'My First Book',
            'isbn' => '123-3213243567',
            'publisher' => 'Acme Books',
        ]);
    }

    public function test_it_lists_books_and_supports_filters(): void
    {
        Book::factory()->create([
            'name' => 'A Game of Thrones',
            'isbn' => '978-0553103540',
            'authors' => ['George R. R. Martin'],
            'number_of_pages' => 694,
            'publisher' => 'Bantam Books',
            'country' => 'United States',
            'release_date' => '1996-08-01',
        ]);

        Book::factory()->create([
            'name' => 'Things Fall Apart',
            'isbn' => '978-0385474542',
            'authors' => ['Chinua Achebe'],
            'number_of_pages' => 209,
            'publisher' => 'Anchor',
            'country' => 'Nigeria',
            'release_date' => '1958-06-17',
        ]);

        $response = $this->getJson('/api/v1/books?country=Nigeria&release_date=1958');

        $response
            ->assertOk()
            ->assertExactJson([
                'status_code' => 200,
                'status' => 'success',
                'data' => [
                    [
                        'id' => 2,
                        'name' => 'Things Fall Apart',
                        'isbn' => '978-0385474542',
                        'authors' => ['Chinua Achebe'],
                        'number_of_pages' => 209,
                        'publisher' => 'Anchor',
                        'country' => 'Nigeria',
                        'release_date' => '1958-06-17',
                    ],
                ],
            ]);
    }

    public function test_it_shows_a_single_book(): void
    {
        $book = Book::factory()->create([
            'name' => 'My First Book',
            'isbn' => '123-3213243567',
            'authors' => ['John Doe'],
            'number_of_pages' => 350,
            'publisher' => 'Acme Books Publishing',
            'country' => 'United States',
            'release_date' => '2019-01-01',
        ]);

        $response = $this->getJson("/api/v1/books/{$book->id}");

        $response
            ->assertOk()
            ->assertExactJson([
                'status_code' => 200,
                'status' => 'success',
                'data' => [
                    'id' => $book->id,
                    'name' => 'My First Book',
                    'isbn' => '123-3213243567',
                    'authors' => ['John Doe'],
                    'number_of_pages' => 350,
                    'publisher' => 'Acme Books Publishing',
                    'country' => 'United States',
                    'release_date' => '2019-01-01',
                ],
            ]);
    }

    public function test_it_updates_a_book(): void
    {
        $book = Book::factory()->create([
            'name' => 'My First Book',
            'isbn' => '123-3213243567',
            'authors' => ['John Doe'],
            'number_of_pages' => 350,
            'publisher' => 'Acme Books',
            'country' => 'United States',
            'release_date' => '2019-08-01',
        ]);

        $response = $this->patchJson("/api/v1/books/{$book->id}", [
            'name' => 'My First Updated Book',
            'publisher' => 'Acme Books Publishing',
            'release_date' => '2019-01-01',
        ]);

        $response
            ->assertOk()
            ->assertExactJson([
                'status_code' => 200,
                'status' => 'success',
                'message' => 'The book My First Book was updated successfully',
                'data' => [
                    'id' => $book->id,
                    'name' => 'My First Updated Book',
                    'isbn' => '123-3213243567',
                    'authors' => ['John Doe'],
                    'number_of_pages' => 350,
                    'publisher' => 'Acme Books Publishing',
                    'country' => 'United States',
                    'release_date' => '2019-01-01',
                ],
            ]);
    }

    public function test_it_deletes_a_book(): void
    {
        $book = Book::factory()->create([
            'name' => 'My first book',
        ]);

        $response = $this->deleteJson("/api/v1/books/{$book->id}");

        $response
            ->assertOk()
            ->assertExactJson([
                'status_code' => 204,
                'status' => 'success',
                'message' => "The book 'My first book' was deleted successfully",
                'data' => [],
            ]);

        $this->assertDatabaseMissing('books', [
            'id' => $book->id,
        ]);
    }

    public function test_it_returns_an_empty_list_when_no_books_exist(): void
    {
        $response = $this->getJson('/api/v1/books');

        $response
            ->assertOk()
            ->assertExactJson([
                'status_code' => 200,
                'status' => 'success',
                'data' => [],
            ]);
    }
}
