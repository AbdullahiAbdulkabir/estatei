<?php

namespace Database\Factories;

use App\Models\Book;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Book>
 */
class BookFactory extends Factory
{
    protected $model = Book::class;

    public function definition(): array
    {
        return [
            'name' => fake()->sentence(3),
            'isbn' => fake()->unique()->isbn13(),
            'authors' => [fake()->name()],
            'country' => fake()->country(),
            'number_of_pages' => fake()->numberBetween(100, 900),
            'publisher' => fake()->company().' Publishing',
            'release_date' => fake()->date(),
        ];
    }
}
