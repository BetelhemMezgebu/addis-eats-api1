<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreDishRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'name' => is_string($this->name)
                ? trim($this->name)
                : $this->name,

            'area' => is_string($this->area)
                ? trim($this->area)
                : $this->area,
        ]);
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'area' => ['required', 'string', 'max:255'],
            'price' => ['required', 'integer', 'min:1'],
            'restaurant_id' => [
                'required',
                'integer',
                'exists:restaurants,id',
            ],
        ];
    }
}
