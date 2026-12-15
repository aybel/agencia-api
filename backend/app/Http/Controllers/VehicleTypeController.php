<?php

namespace App\Http\Controllers;

use App\Http\Requests\VehicleType\FilterVehicleTypeRequest;
use App\Http\Requests\VehicleType\StoreVehicleTypeRequest;
use App\Http\Requests\VehicleType\UpdateVehicleTypeRequest;
use App\Http\Resources\VehicleTypeResource;
use App\Http\Responses\FilterResponse;
use App\Repositories\VehicleType\VehicleTypeRepositoryInterface;
use Illuminate\Http\JsonResponse;

class VehicleTypeController extends Controller
{
    public function __construct(private readonly VehicleTypeRepositoryInterface $VehicleTypes) {}

    public function filter(FilterVehicleTypeRequest $request): JsonResponse
    {
        $result = $this->VehicleTypes->filter($request->filters(), $request->orderBy(), $request->pagination());

        return response()->json(FilterResponse::from($result, VehicleTypeResource::class)->toResponse());
    }

    public function store(StoreVehicleTypeRequest $request): JsonResponse
    {
        $VehicleType = $this->VehicleTypes->create($request->validated());

        return response()->json(new VehicleTypeResource($VehicleType), 201);
    }
    public function update(UpdateVehicleTypeRequest $request, int $id): JsonResponse
    {
        $VehicleType = $this->VehicleTypes->update($request->validated(),$id);

        return response()->json(new VehicleTypeResource($VehicleType));
    }
    public function destroy(int $id): JsonResponse
    {
        $this->VehicleTypes->delete($id);

        return response()->json(null, 204);
    }
}
