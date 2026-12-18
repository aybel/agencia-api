<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;

use App\Models\Concerns\RecordsAuthor;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Car extends Model
{
    use SoftDeletes;

    use RecordsAuthor;
    /** @use HasFactory<CarFactory> */
    use HasFactory;

    //status=Estatus en el inventario. new: nuevo, used: usado, sold: vendido
    protected $fillable = [
        'sub_brand_id',
        'vehicle_type_id',
        'model_year',
        'mileage',
        'price_mxn',
        'status',
        'branch_id',
        'vin',
        'license_plate',
        'color',
    ];

    // Las FK se indican explícitamente: el nombre por defecto de Eloquent sale del nombre del método.
    public function subbrand(): BelongsTo
    {
        return $this->belongsTo(SubBrand::class, 'sub_brand_id')->withTrashed();
    }

    public function vehicletype(): BelongsTo
    {
        return $this->belongsTo(VehicleType::class, 'vehicle_type_id');
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class, 'branch_id')->withTrashed();
    }

    public function usercreated(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by_user_id');
    }

    public function userupdated(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by_user_id');
    }
}
