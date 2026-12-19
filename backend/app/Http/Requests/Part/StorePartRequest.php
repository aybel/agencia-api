<?php

namespace App\Http\Requests\Part;

use App\Models\Part;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePartRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user() !== null && $this->user()->can('parts.create');
    }

    /** @return array<string, array<int, mixed>> */
    public function rules(): array
    {
        return [
            // Solo se comparan los SKU activos: el índice parcial de la base hace lo mismo.
            'sku' => ['required', 'string', 'max:50', Rule::unique(Part::class, 'sku')->withoutTrashed()],
            'name' => ['required', 'string', 'max:150'],
            'unit' => ['required', 'string', Rule::in(['pza', 'l', 'kg'])],
            'cost_mxn' => ['required', 'numeric', 'min:0', 'max:99999999.99'],
            'price_mxn' => ['required', 'numeric', 'min:0', 'max:99999999.99'],
            'stock' => ['sometimes', 'numeric', 'min:0', 'max:9999999999.99'],
            'is_active' => ['required', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'sku.required' => 'El SKU es obligatorio',
            'sku.string' => 'El SKU debe ser texto',
            'sku.max' => 'El SKU no debe exceder los 50 caracteres',
            'sku.unique' => 'Ya existe una refacción activa con ese SKU',
            'name.required' => 'El nombre es obligatorio',
            'name.string' => 'El nombre debe ser texto',
            'name.max' => 'El nombre no debe exceder los 150 caracteres',
            'unit.required' => 'La unidad es obligatoria',
            'unit.in' => 'La unidad debe ser pza (pieza), l (litro) o kg (kilogramo)',
            'cost_mxn.required' => 'El costo es obligatorio',
            'cost_mxn.numeric' => 'El costo debe ser un número',
            'cost_mxn.min' => 'El costo no puede ser negativo',
            'cost_mxn.max' => 'El costo es demasiado grande',
            'price_mxn.required' => 'El precio es obligatorio',
            'price_mxn.numeric' => 'El precio debe ser un número',
            'price_mxn.min' => 'El precio no puede ser negativo',
            'price_mxn.max' => 'El precio es demasiado grande',
            'stock.numeric' => 'Las existencias deben ser un número',
            'stock.min' => 'Las existencias no pueden ser negativas',
            'stock.max' => 'Las existencias son demasiado grandes',
            'is_active.required' => 'Activa es obligatorio, debe ser verdadero o falso',
            'is_active.boolean' => 'Activa debe ser verdadero o falso',
        ];
    }
}
