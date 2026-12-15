<?php

namespace App\Http\Requests\VehicleType;

use Illuminate\Foundation\Http\FormRequest;

class UpdateVehicleTypeRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user() !== null && $this->user()->can('vehicle_types.update');
    }

    /** @return array<string, array<int, mixed>> */
    public function rules(): array
    {
        return [
            'code' => ['required', 'string', 'max:20'],
            'name'=> ['required', 'string','max:50'],
            'is_active'=> ['required', 'boolean'],
        ];
    }
    public function messages(): array
    {
        return [
            'code.required'=>'El código es obligatorio',
            'code.max'=>'El código no debe exceder los 20 carácteres',
            'code.string'=> 'El código debe ser texto',
            'name.required'=> 'El nombre es obligatorio',
            'name.max'=>'El nombre no deben exeder los 50 carácteres',
            'name.string'=> 'El nombre debe ser texto',
            'is_active.required'=> 'Activo es obligatorio debe ser Verdadero o Falso',
        ];
    }
}
