<?php

namespace App\Http\Requests\City;

use App\Http\Requests\FilterRequest;

class FilterCityRequest extends FilterRequest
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

        return true;
    }

    /** @return array<string, 'string'|'integer'|'numeric'|'date'> */
    protected function filterableFields(): array
    {
        return [
            'id' => 'integer',
            'state_id' => 'integer',
            'code' => 'string',
            'name' => 'string',
            'created_at' => 'date',
            'updated_at' => 'date',
        ];
    }
}
