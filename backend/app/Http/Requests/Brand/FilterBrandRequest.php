<?php

namespace App\Http\Requests\Brand;

use App\Http\Requests\FilterRequest;

class FilterBrandRequest extends FilterRequest
{

    public function authorize(): bool
    {
        // 1. Verificar que el usuario esté logueado
        if (! $this->user()) {
            return false;
        }

        // 2. Verificar si el usuario tiene el permiso para ver sucursales
        return $this->user()->can('brands.view_any');
    }
    public function filterableFields(): array {
        return [
            'id'=>'integer',
            'name'=> 'string',
            'created_at'=>'date',
            'updated_at'=> 'date',
        ];

    }
}
