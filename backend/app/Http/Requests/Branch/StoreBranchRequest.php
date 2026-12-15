<?php

namespace App\Http\Requests\Branch;

use Illuminate\Foundation\Http\FormRequest;

class StoreBranchRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user() !== null && $this->user()->can('branches.create');
    }

    /** @return array<string, array<int, mixed>> */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'city_id' => ['required', 'integer', 'exists:cities,id'],
            'address' => ['required', 'string', 'max:150'],
        ];
    }
    public function messages(): array
    {
        return [
            'name.required'=>'El nombre es obligatorio',
            'name.string'=>'El nombre debe ser un texto',
            'name.max'=>'El nombre no puede tener mas de 100 caracteres',
            'city_id.required'=>'La ciudad es obligatoria',
            'city_id.integer'=>'La ciudad debe ser un numero entero',
            'city_id.exists'=>'La ciudad no existe',
            'address.required'=>'La direccion es obligatoria',
            'address.string'=>'La direccion debe ser un texto',
            'address.max'=>'La direccion no puede tener mas de 150 caracteres',
        ];
    }
}
