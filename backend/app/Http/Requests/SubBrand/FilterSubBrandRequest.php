<?php

namespace App\Http\Requests\SubBrand;

use App\Http\Requests\FilterRequest;

class FilterSubBrandRequest extends FilterRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null && $this->user()->can('brands.create');
    }

    public function filterableFields(): array
    {
        return [
            'id' => 'integer',
            'brand_id' => 'integer',
            'name' => 'string',
            'created_at' => 'date',
            'updated_at' => 'date',
        ];
    }
}
