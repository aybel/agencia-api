<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class City extends Model
{
    /** La ciudad guarda la llave foránea (`cities.state_id`), por eso es BelongsTo y no HasOne. */
    public function state(): BelongsTo
    {
        return $this->belongsTo(State::class);
    }
}
