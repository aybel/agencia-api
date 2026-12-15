<?php

namespace App\Http\Requests\Customer;

use Illuminate\Foundation\Http\FormRequest;

class StoreCustomerRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user() !== null && $this->user()->can('customers.create');
    }

    /** @return array<string, array<int, mixed>> */
    public function rules(): array
    {
        return [
            'first_name' => ['required', 'string', 'max:50'],
            'last_name'=> ['required', 'string','max:50'],
            'email'=> ['required', 'string','email','max:100'],
            'phone'=> ['required', 'string','max:100'],
            'city_id' => ['required', 'integer', 'exists:cities,id'],
            'registration_date' => ['required', 'date' ],
        ];
    }
    public function messages(): array
    {
        return [
            'first_name.required'=>'El nombre es obligatorio',
            'fits_name.max'=>'El nombre no debe exceder los 50 carácteres',
            'first_name.string'=> 'El nombre debe ser una cadena de texto',
            'last_name.required'=> 'Los apellidos son obligatorios',
            'last_name.max'=>'Los apellidos no deben exeder los 50 carácteres',
            'email.required'=> 'El email es obligatorio',
            'email.max'=>'El correo no debe exceder los 100 carácteres',
            'phone.required'=> 'El número teléfonico es obligatorio',
            'phone.max'=>'El número de teléfono no debe exceder los 100 carácteres',
            'city_id' => 'La ciudad es obligatoria',
            'city_id.exists' => 'La ciudad seleccionada no existe',
            'registration_date' => 'La fecha de registro es obligatoria',
            'registration_date.date' => 'La fecha de registro no tiene un formato válido',

        ];
    }
}
