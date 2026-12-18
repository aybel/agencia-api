<?php

namespace App\Models;

use App\Models\Concerns\RecordsAuthor;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SubBrand extends Model
{
    use RecordsAuthor;

    protected $fillable = [
        'brand_id',
        'name'
    ];
    public function brand(): BelongsTo
    {
        return $this->BelongsTo(Brand::class);
    }
}
