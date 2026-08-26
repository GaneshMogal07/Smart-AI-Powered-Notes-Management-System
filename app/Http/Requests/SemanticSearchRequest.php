<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class SemanticSearchRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'query' => ['required', 'string', 'min:2', 'max:1000'],
            'limit' => ['nullable', 'integer', 'min:1', 'max:50'],
            'category' => ['nullable', 'string', 'max:50'],
            'min_score' => ['nullable', 'numeric', 'min:0.0', 'max:1.0'],
        ];
    }

    public function messages(): array
    {
        return [
            'query.required' => 'A search query string is required for semantic search.',
            'query.min' => 'Search query must be at least 2 characters.',
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json([
            'success' => false,
            'message' => 'Semantic search validation error',
            'errors' => $validator->errors(),
        ], 422));
    }
}
