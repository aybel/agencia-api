<?php

namespace App\Models;

use App\Models\Concerns\RecordsAuthor;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/** Refacción, insumo o accesorio con existencias. Se borra con borrado lógico (deleted_at). */
class Part extends Model
{
    use RecordsAuthor;
    use SoftDeletes;

    protected $fillable = [
        'sku',
        'name',
        'unit',
        'cost_mxn',
        'price_mxn',
        'stock',
        'is_active',
    ];

    protected $casts = [
        'cost_mxn' => 'decimal:2',
        'price_mxn' => 'decimal:2',
        'stock' => 'decimal:2',
        'is_active' => 'boolean',
    ];
}
