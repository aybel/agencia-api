<?php

namespace App\Http\Requests\Customer;

use App\Http\Requests\FilterRequest;

class FilterCustomerRequest extends FilterRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // 1. Verificar que el usuario esté logueado
        if (! $this->user()) {
            return false;
        }

        // 2. Verificar si el usuario tiene el permiso para ver sucursales
        return $this->user()->can('customers.view_any');
    }

    /** @return array<string, 'string'|'integer'|'numeric'|'date'> */
    protected function filterableFields(): array
    {
        return [
            'id' => 'integer',
            'first_name' => 'string',
            'last_name'=> 'string',
            'email'=> 'string',
            'phone'=> 'string',
            'city_id' => 'integer',
            'address' => 'string',
            'registration_date'=>date('Y-m-d'),
            'created_at' => 'date',
            'updated_at' => 'date',
        ];
    }
}
