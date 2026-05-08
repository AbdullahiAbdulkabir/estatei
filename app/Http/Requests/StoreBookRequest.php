<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreBookRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return $this->bookRules();
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'authors' => $this->normalizeAuthors($this->input('authors')),
        ]);
    }

    protected function bookRules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'isbn' => ['required', 'string', 'max:255', Rule::unique('books', 'isbn')],
            'authors' => ['required', 'array', 'min:1'],
            'authors.*' => ['required', 'string', 'max:255'],
            'country' => ['required', 'string', 'max:255'],
            'number_of_pages' => ['required', 'integer', 'min:1'],
            'publisher' => ['required', 'string', 'max:255'],
            'release_date' => ['required', 'date'],
        ];
    }

    protected function normalizeAuthors(mixed $authors): mixed
    {
        if (is_string($authors)) {
            return array_values(array_filter(array_map('trim', explode(',', $authors))));
        }

        return $authors;
    }
}
