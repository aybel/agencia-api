<?php

namespace App\Http\Requests\Part;

use App\Http\Requests\FilterRequest;

class FilterPartRequest extends FilterRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user() !== null && $this->user()->can('parts.view_any');
    }

    /**
     * is_active es integer (1: activa, 0: dada de baja), porque FilterRequest no maneja booleanos.
     *
     * @return array<string, 'string'|'integer'|'numeric'|'date'>
     */
    protected function filterableFields(): array
    {
        return [
            'id' => 'integer',
            'sku' => 'string',
            'name' => 'string',
            'unit' => 'string',
            'cost_mxn' => 'numeric',
            'price_mxn' => 'numeric',
            'stock' => 'numeric',
            'is_active' => 'integer',
            'created_at' => 'date',
            'updated_at' => 'date',
        ];
    }
}
