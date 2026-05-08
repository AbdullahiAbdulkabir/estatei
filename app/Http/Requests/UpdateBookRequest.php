<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateBookRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'isbn' => [
                'sometimes',
                'required',
                'string',
                'max:255',
                Rule::unique('books', 'isbn')->ignore($this->route('book')),
            ],
            'authors' => ['sometimes', 'required', 'array', 'min:1'],
            'authors.*' => ['required', 'string', 'max:255'],
            'country' => ['sometimes', 'required', 'string', 'max:255'],
            'number_of_pages' => ['sometimes', 'required', 'integer', 'min:1'],
            'publisher' => ['sometimes', 'required', 'string', 'max:255'],
            'release_date' => ['sometimes', 'required', 'date'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $authors = $this->input('authors');

        if (is_string($authors)) {
            $this->merge([
                'authors' => array_values(array_filter(array_map('trim', explode(',', $authors)))),
            ]);
        }
    }
}
