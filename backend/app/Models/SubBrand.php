<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SubBrand extends Model
{
    protected $fillable = [
        'brand_id',
        'name'
    ];
      public function brand(): BelongsTo
    {
        return $this->BelongsTo(Brand::class);
    }
}
