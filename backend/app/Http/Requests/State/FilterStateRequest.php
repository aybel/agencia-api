<?php

namespace App\Http\Requests\State;

use App\Http\Requests\FilterRequest;

class FilterStateRequest extends FilterRequest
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

    public function filterableFields(): array
    {
        return [
            'id' => 'integer',
            'name' => 'string',
            'short_name' => 'string',
            'created_at' => 'date',
            'updated_at' => 'date',
        ];
    }
}
