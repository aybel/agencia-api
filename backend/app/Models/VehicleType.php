<?php

namespace App\Models;

use App\Models\Concerns\RecordsAuthor;

use Illuminate\Database\Eloquent\Model;

class VehicleType extends Model
{
    use RecordsAuthor;

    protected $fillable = [
        'code',
        'name',
        'is_active'
    ];
}
