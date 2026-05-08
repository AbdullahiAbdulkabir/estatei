<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class IndexBookRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['nullable', 'string'],
            'country' => ['nullable', 'string'],
            'publisher' => ['nullable', 'string'],
            'release_date' => ['nullable', 'integer', 'digits:4'],
        ];
    }
}
