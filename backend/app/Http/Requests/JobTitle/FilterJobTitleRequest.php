<?php

namespace App\Http\Requests\JobTitle;

use App\Http\Requests\FilterRequest;

class FilterJobTitleRequest extends FilterRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user() !== null && $this->user()->can('job_titles.view_any');
    }

    /**
     * is_active es integer (1: en uso, 0: dado de baja), porque FilterRequest no maneja booleanos.
     *
     * @return array<string, 'string'|'integer'|'numeric'|'date'>
     */
    protected function filterableFields(): array
    {
        return [
            'id' => 'integer',
            'code' => 'string',
            'name' => 'string',
            'is_active' => 'integer',
            'created_at' => 'date',
            'updated_at' => 'date',
        ];
    }
}
