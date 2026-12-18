<?php

namespace App\Http\Requests\SubBrand;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSubBrandRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }
    public function rules()
    {
        return [
            "name" => ['required', 'string', 'max:50'],
            "brand_id" => ['required', 'integer', 'exists:brands,id'],
        ];
    }
    public function messages()
    {
        return [
            'name.required' => 'El nombre es obligatorio',
            'name.string' => 'El nombre debe ser un texto',
            'name.max' => 'El nombre no puede tener mas de 50 caracteres',
            'brand_id.required' => 'La marca es obligatoria',
            'brand_id.integer' => 'La marca debe ser un número, el id del catálogo de Marcas',
            'brand_id.exists' => 'La marca no existe',
        ];
    }
}
