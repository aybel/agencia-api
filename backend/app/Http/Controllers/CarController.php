<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\Car\FilterCarRequest;
use App\Http\Requests\Car\StoreCarRequest;
use App\Http\Requests\Car\UpdateCarRequest;
use App\Http\Resources\CarResource;
use App\Http\Responses\FilterResponse;
use App\Repositories\Car\CarRepositoryInterface;
use Illuminate\Http\JsonResponse;

class CarController extends Controller
{
    public function __construct(private readonly CarRepositoryInterface $Cars) {}

    public function filter(FilterCarRequest $request): JsonResponse
    {
        $result = $this->Cars->filter($request->filters(), $request->orderBy(), $request->pagination());

        return response()->json(FilterResponse::from($result, CarResource::class)->toResponse());
    }

    public function store(StoreCarRequest $request): JsonResponse
    {
        $Car = $this->Cars->create($request->validated());

        return response()->json(new CarResource($Car), 201);
    }
    public function update(UpdateCarRequest $request, int $id): JsonResponse
    {
        $Car = $this->Cars->update($id, $request->validated());
        return response()->json(new CarResource($Car));
    }
    public function destroy(int $id): JsonResponse
    {
        $this->Cars->delete($id);

        return response()->json(null, 204);
    }
}
