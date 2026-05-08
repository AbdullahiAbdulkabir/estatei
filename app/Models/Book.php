<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'isbn',
        'authors',
        'country',
        'number_of_pages',
        'publisher',
        'release_date',
    ];

    protected function casts(): array
    {
        return [
            'authors' => 'array',
            'release_date' => 'date:Y-m-d',
        ];
    }

    public function scopeFilter(Builder $query, array $filters): Builder
    {
        return $query
            ->when(
                $filters['name'] ?? null,
                fn (Builder $builder, string $name) => $builder->where('name', 'like', '%'.$name.'%')
            )
            ->when(
                $filters['country'] ?? null,
                fn (Builder $builder, string $country) => $builder->where('country', 'like', '%'.$country.'%')
            )
            ->when(
                $filters['publisher'] ?? null,
                fn (Builder $builder, string $publisher) => $builder->where('publisher', 'like', '%'.$publisher.'%')
            )
            ->when(
                $filters['release_date'] ?? null,
                fn (Builder $builder, int|string $year) => $builder->whereYear('release_date', (int) $year)
            );
    }
}
