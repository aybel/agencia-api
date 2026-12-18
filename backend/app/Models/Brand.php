<?php

namespace App\Models;

use App\Models\Concerns\RecordsAuthor;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class Brand extends Model
{
    use RecordsAuthor;

    /** @use HasFactory<BrandFactory> */
    use HasFactory;

    protected $fillable = [
        'name'
    ];
}
