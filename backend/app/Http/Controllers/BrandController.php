<?php

namespace App\Http\Controllers;

use App\Http\Requests\Brand\FilterBrandRequest;
use App\Http\Requests\Brand\StoreBrandRequest;
use App\Http\Requests\Brand\UpdateBrandRequest;
use App\Http\Resources\BrandResource;
use App\Http\Responses\FilterResponse;
use App\Repositories\Brand\BrandRepositoryInterface;
use Illuminate\Http\JsonResponse;

class BrandController extends Controller
{
    public function __construct(private readonly BrandRepositoryInterface $Brands) {}

    /** Filtrado avanzado de sucursales. */
    public function filter(FilterBrandRequest $request): JsonResponse
    {
        $result = $this->Brands->filter($request->filters(), $request->orderBy(), $request->pagination());

        return response()->json(FilterResponse::from($result, BrandResource::class)->toResponse());
    }

    public function store(StoreBrandRequest $request): JsonResponse
    {
        $Brand = $this->Brands->create($request->validated());

        return response()->json(new BrandResource($Brand), 201);
    }
    public function update(UpdateBrandRequest $request, int $id): JsonResponse
    {
        $Brand = $this->Brands->update($id, $request->validated());

        return response()->json(new BrandResource($Brand));
    }
    public function destroy(int $id): JsonResponse
    {
        $this->Brands->delete($id);

        return response()->json(null, 204);
    }
}
