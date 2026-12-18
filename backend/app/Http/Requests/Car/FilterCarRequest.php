<?php

namespace App\Http\Requests\Car;

use App\Http\Requests\FilterRequest;

class FilterCarRequest extends FilterRequest
{

    public function authorize(): bool
    {
        // 1. Verificar que el usuario esté logueado
        if (! $this->user()) {
            return false;
        }

        // 2. Verificar si el usuario tiene el permiso para ver sucursales
        return $this->user()->can('cars.view_any');
    }
    public function filterableFields(): array {
        return [
            'id'=>'integer',
            'sub_brand_id'=>'integer',
            'vehicle_type_id'=>'integer',
            'model_year'=>'integer',
            'mileage'=>'integer',
            'price_mxn'=>'double',
            'status'=>'string',
            'branch_id'=>'integer',
            'vin'=>'string',
            'license_plate'=> 'string',
            'color'=>'string',
            'created_at'=>'date',
            'updated_at'=> 'date',
            'created_by_user_id',
            'updated_by_user_id'
        ];

    }
}
