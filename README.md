# Estatei Books API

This project is a Laravel 11 REST API built for the Estate Intelligence coding assignment. It provides:

- `GET /api/external-books` to search books from the Ice And Fire API
- `CRUD /api/v1/books` for a local books database
- automated feature tests covering the required behavior

## Tech Stack

- PHP 8.2+
- Laravel 11
- SQLite by default
- PHPUnit for automated tests

## Design Notes

The implementation keeps responsibilities small and focused:

- controllers handle HTTP orchestration only
- form requests validate and normalize input
- a dedicated service integrates with the Ice And Fire API
- API resources keep the JSON response shape consistent
- the `Book` model owns local filtering logic through a query scope

This keeps the codebase aligned with DRY, KISS, and SOLID principles.

## Setup

1. Clone the repository.
2. Install dependencies:

```bash
composer install
```

3. Create the environment file:

```bash
cp .env.example .env
```

4. Generate the application key:

```bash
php artisan key:generate
```

5. Create the SQLite database file if it does not already exist:

```bash
touch database/database.sqlite
```

6. Run migrations:

```bash
php artisan migrate
```

7. Start the development server:

```bash
php artisan serve
```

The API will be available at `http://127.0.0.1:8000`.

## Running Tests

```bash
php artisan test
```

## Environment

The only optional service configuration is:

```env
ICE_AND_FIRE_BASE_URL=https://anapioficeandfire.com/api
```

## API Endpoints

### External Books

`GET /api/external-books?name={bookName}`

Example:

```bash
curl "http://127.0.0.1:8000/api/external-books?name=A%20Game%20of%20Thrones"
```

Success response:

```json
{
  "status_code": 200,
  "status": "success",
  "data": [
    {
      "name": "A Game of Thrones",
      "isbn": "978-0553103540",
      "authors": ["George R. R. Martin"],
      "number_of_pages": 694,
      "publisher": "Bantam Books",
      "country": "United States",
      "release_date": "1996-08-01"
    }
  ]
}
```

Not found response:

```json
{
  "status_code": 404,
  "Status": "not found",
  "data": []
}
```

### Local Books

#### Create

`POST /api/v1/books`

Payload:

```json
{
  "name": "My First Book",
  "isbn": "123-3213243567",
  "authors": ["John Doe"],
  "country": "United States",
  "number_of_pages": 350,
  "publisher": "Acme Books",
  "release_date": "2019-08-01"
}
```

#### List

`GET /api/v1/books`

Optional query parameters:

- `name`
- `country`
- `publisher`
- `release_date` as a 4-digit year

Example:

```bash
curl "http://127.0.0.1:8000/api/v1/books?country=United%20States&release_date=1996"
```

#### Show

`GET /api/v1/books/{id}`

#### Update

`PATCH /api/v1/books/{id}`

You may send any subset of:

- `name`
- `isbn`
- `authors`
- `country`
- `number_of_pages`
- `publisher`
- `release_date`

#### Delete

- `DELETE /api/v1/books/{id}`
- `POST /api/v1/books/{id}/delete`

Note: the assignment requires a JSON body containing `"status_code": 204` for deletes. Since HTTP `204 No Content` responses should not include a body, this implementation returns a JSON payload with `status_code: 204` using HTTP `200 OK` so the response remains machine-readable and matches the assignment format.

## Project Structure

- [routes/api.php](/Users/abdullahiabdulkabir/Documents/projects/side/estatei/routes/api.php)
- [app/Http/Controllers/ExternalBookController.php](/Users/abdullahiabdulkabir/Documents/projects/side/estatei/app/Http/Controllers/ExternalBookController.php)
- [app/Http/Controllers/Api/V1/BookController.php](/Users/abdullahiabdulkabir/Documents/projects/side/estatei/app/Http/Controllers/Api/V1/BookController.php)
- [app/Services/IceAndFireBookService.php](/Users/abdullahiabdulkabir/Documents/projects/side/estatei/app/Services/IceAndFireBookService.php)
- [tests/Feature/BookApiTest.php](/Users/abdullahiabdulkabir/Documents/projects/side/estatei/tests/Feature/BookApiTest.php)

## Submission Checklist

- Laravel framework used
- README documented in English
- project setup documented
- external API integration implemented
- local CRUD implemented
- search filters implemented
- automated tests included
