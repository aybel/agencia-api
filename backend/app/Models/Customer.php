<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;

use App\Models\Concerns\RecordsAuthor;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Customer extends Model
{
    use SoftDeletes;

    use RecordsAuthor;


 protected $fillable = [
        'first_name',
        'last_name',
        'phone',
        'email',
        'city_id',
        'registration_date',
    ];
    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class);
    }
}
