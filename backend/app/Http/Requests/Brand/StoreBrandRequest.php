<?php

namespace App\Http\Requests\Brand;

use Illuminate\Foundation\Http\FormRequest;

class StoreBrandRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null && $this->user()->can('brands.create');
    }
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],

        ];
    }
    public function messages(): array
    {
        return [
            'name.required' => 'El nombre es obligatorio',
            'name.string' => 'El nombre debe ser un texto',
            'name.max' => 'El nombre no puede tener mas de 100 caracteres',
        ];
    }
}
