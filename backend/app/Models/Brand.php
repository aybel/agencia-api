<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;

use App\Models\Concerns\RecordsAuthor;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class Brand extends Model
{
    use SoftDeletes;

    use RecordsAuthor;

    /** @use HasFactory<BrandFactory> */
    use HasFactory;

    protected $fillable = [
        'name'
    ];
}
