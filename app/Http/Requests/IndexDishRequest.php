<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class IndexDishRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'area' => ['sometimes', 'nullable', 'string', 'max:255'],
            'max_price' => ['sometimes', 'nullable', 'integer', 'min:1'],
            'fasting' => ['sometimes', 'boolean'],
            'sort' => ['sometimes', 'nullable', 'in:name,-name,price,-price'],
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:100'],
        ];
    }

    public function filters(): array
    {
        return $this->validated();
    }
}
