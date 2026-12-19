<?php

namespace App\Http\Requests\JobTitle;

use App\Models\JobTitle;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateJobTitleRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user() !== null && $this->user()->can('job_titles.update');
    }

    /** @return array<string, array<int, mixed>> */
    public function rules(): array
    {
        return [
            'code' => ['required', 'string', 'max:30', Rule::unique(JobTitle::class, 'code')->ignore($this->route('id'))],
            'name' => ['required', 'string', 'max:80'],
            'is_active' => ['required', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'code.required' => 'El código es obligatorio',
            'code.string' => 'El código debe ser texto',
            'code.max' => 'El código no debe exceder los 30 caracteres',
            'code.unique' => 'Ya existe un puesto con ese código',
            'name.required' => 'El nombre es obligatorio',
            'name.string' => 'El nombre debe ser texto',
            'name.max' => 'El nombre no debe exceder los 80 caracteres',
            'is_active.required' => 'Activo es obligatorio, debe ser verdadero o falso',
            'is_active.boolean' => 'Activo debe ser verdadero o falso',
        ];
    }
}
