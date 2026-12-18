<?php

namespace App\Http\Resources;

use App\Models\Car;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin Car */
class CarResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * Las relaciones solo aparecen si el repository las cargó (CarRepository::getRelations).
     * Cada una muestra solo las columnas que el repository selecciona, para no devolver
     * campos vacíos. Los resources completos (SubBrandResource, BranchResource...) se usan en sus propios endpoints.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'sub_brand_id' => $this->sub_brand_id,
            'vehicle_type_id' => $this->vehicle_type_id,
            'model_year' => $this->model_year,
            'mileage' => $this->mileage,
            'price_mxn' => $this->price_mxn,
            'status' => $this->status,
            'branch_id' => $this->branch_id,
            'vin' => $this->vin,
            'license_plate' => $this->license_plate,
            'color' => $this->color,
            'sub_brand' => $this->whenLoaded('subbrand', fn () => [
                'id' => $this->subbrand->id,
                'name' => $this->subbrand->name,
                'brand' => $this->when($this->subbrand->relationLoaded('brand'), fn () => [
                    'id' => $this->subbrand->brand->id,
                    'name' => $this->subbrand->brand->name,
                ]),
            ]),
            'vehicle_type' => $this->whenLoaded('vehicletype', fn () => [
                'id' => $this->vehicletype->id,
                'code' => $this->vehicletype->code,
                'name' => $this->vehicletype->name,
            ]),
            'branch' => $this->whenLoaded('branch', fn () => [
                'id' => $this->branch->id,
                'name' => $this->branch->name,
                'city' => $this->when($this->branch->relationLoaded('city'), fn () => [
                    'id' => $this->branch->city->id,
                    'name' => $this->branch->city->name,
                ]),
            ]),
            'created_by' => $this->whenLoaded('usercreated', fn () => [
                'id' => $this->usercreated->id,
                'name' => $this->usercreated->name,
            ]),
            'updated_by' => $this->whenLoaded('userupdated', fn () => [
                'id' => $this->userupdated->id,
                'name' => $this->userupdated->name,
            ]),
            'created_by_user_id' => $this->created_by_user_id,
            'updated_by_user_id' => $this->updated_by_user_id,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
