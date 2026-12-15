<?php

namespace App\Http\Requests\VehicleType;

use App\Http\Requests\FilterRequest;

class FilterVehicleTypeRequest extends FilterRequest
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
        return $this->user()->can('vehicle_types.view_any');
    }

    /** @return array<string, 'string'|'integer'|'numeric'|'date'> */
    protected function filterableFields(): array
    {
        return [
            'id' => 'integer',
            'code' => 'string',
            'name'=> 'string',
            'is_active'=> 'boolean',
            'created_at' => 'date',
            'updated_at' => 'date',
        ];
    }
}
