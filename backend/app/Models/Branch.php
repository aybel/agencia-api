<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;

use App\Models\Concerns\RecordsAuthor;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Branch extends Model
{
    use SoftDeletes;

    use RecordsAuthor;

    /** @use HasFactory<BranchFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
        'city_id',
        'address',
    ];
    /**
     * Branch guarda la llave de la ciudad en la que se encuentra
     * Summary of city
     */
    public function city(): BelongsTo
    {
        return $this->BelongsTo(City::class);
    }
}
