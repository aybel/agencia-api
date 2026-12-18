<?php

namespace App\Http\Requests\Car;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCarRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null && $this->user()->can('cars.update');
    }
    public function rules(): array
    {
         $carId = $this->route('cars'); // ajusta al nombre real del parámetro de ruta
        return [
            'sub_brand_id' => ['required', 'integer', 'exists:sub_brands,id'],
            'vehicle_type_id' => ['required', 'integer', 'exists:vehicle_types,id'],
            'brand_id' => ['required', 'integer', 'exists:brands,id'],
            'model_year' => ['required', 'integer', 'min:1900', 'max:' . (date('Y') + 1)],
            'mileage' => ['required', 'integer', 'min:0'],
            'price_mxn' => ['required', 'numeric', 'min:0'],
            'status' => ['required', 'string', 'max:10', 'in:new,used,sold'],
            'vin'             => [
                'nullable',
                'string',
                'size:17',
                'alpha_num',
                Rule::unique('vehicles', 'vin')->ignore($carId),
            ],
            'license_plate' => ['nullable', 'string', 'max:15'],
            'color' => ['nullable', 'string', 'max:30'],
        ];
    }
    public function messages(): array
    {
        return [
            // sub_brand_id
            'sub_brand_id.required' => 'La sub-marca es obligatoria.',
            'sub_brand_id.integer'  => 'La sub-marca debe ser un número entero.',
            'sub_brand_id.exists'   => 'La sub-marca seleccionada no existe.',

            // vehicle_type_id
            'vehicle_type_id.required' => 'El tipo de vehículo es obligatorio.',
            'vehicle_type_id.integer'  => 'El tipo de vehículo debe ser un número entero.',
            'vehicle_type_id.exists'   => 'El tipo de vehículo seleccionado no existe.',

            // brand_id
            'brand_id.required' => 'La marca es obligatoria.',
            'brand_id.integer'  => 'La marca debe ser un número entero.',
            'brand_id.exists'   => 'La marca seleccionada no existe.',

            // model_year
            'model_year.required' => 'El año del modelo es obligatorio.',
            'model_year.integer'  => 'El año del modelo debe ser un número entero.',
            'model_year.min'      => 'El año del modelo no puede ser menor a 1900.',
            'model_year.max'      => 'El año del modelo no puede ser mayor al año actual + 1.',

            // mileage
            'mileage.required' => 'El kilometraje es obligatorio.',
            'mileage.integer'  => 'El kilometraje debe ser un número entero.',
            'mileage.min'      => 'El kilometraje no puede ser negativo.',

            // price_mxn
            'price_mxn.required' => 'El precio es obligatorio.',
            'price_mxn.numeric'  => 'El precio debe ser un valor numérico.',
            'price_mxn.min'      => 'El precio no puede ser negativo.',

            // status
            'status.required' => 'El estado es obligatorio.',
            'status.string'   => 'El estado debe ser un texto.',
            'status.max'      => 'El estado no puede tener más de 10 caracteres.',
            'status.in'       => 'El estado debe ser uno de: new, used, sold.',

            // vin
            'vin.string'    => 'El Número de serie debe ser un texto.',
            'vin.size'      => 'El Número de serie debe tener exactamente 17 caracteres.',
            'vin.alpha_num' => 'El Número de serie solo puede contener letras y números.',
            'vin.unique'    => 'Este Número de serie ya está registrado.',

            // license_plate
            'license_plate.string' => 'La placa debe ser un texto.',
            'license_plate.max'    => 'La placa no puede tener más de 15 caracteres.',

            // color
            'color.string' => 'El color debe ser un texto.',
            'color.max'    => 'El color no puede tener más de 30 caracteres.',
        ];
    }
}
