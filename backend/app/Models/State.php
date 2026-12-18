<?php

namespace App\Models;

use App\Models\Concerns\RecordsAuthor;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class State extends Model
{
    use RecordsAuthor;

    //
    public function cities(): HasMany
    {
        return $this->hasMany(City::class);
    }
}
