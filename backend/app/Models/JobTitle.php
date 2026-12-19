<?php

namespace App\Models;

use App\Models\Concerns\RecordsAuthor;
use Illuminate\Database\Eloquent\Model;

/** Puesto de los empleados (catálogo job_titles). Se da de baja con is_active, no con borrado. */
class JobTitle extends Model
{
    use RecordsAuthor;

    protected $fillable = [
        'code',
        'name',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];
}
