<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CityResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'state_id' => $this->state_id,
            'code' => $this->code,
            'name' => $this->name,
            // Solo si el repository cargó la relación (getRelations): evita consultas por fila.
            'state' => new StateResource($this->whenLoaded('state')),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
