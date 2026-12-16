<?php

namespace App\Http\Controllers;

use App\Http\Requests\SubBrand\FilterSubBrandRequest;
use App\Http\Requests\SubBrand\StoreSubBrandRequest;
use App\Http\Requests\SubBrand\UpdateSubBrandRequest;
use App\Http\Resources\SubBrandResource;
use App\Http\Responses\FilterResponse;
use App\Repositories\SubBrand\SubBrandRepositoryInterface;
use Illuminate\Http\JsonResponse;


class SubBrandController extends Controller
{
    public function __construct(private readonly SubBrandRepositoryInterface $SubBrands) {}
    /** Filtrado avanzado de modelos. */
    public function filter(FilterSubBrandRequest $request): JsonResponse
    {
        $result = $this->SubBrands->filter($request->filters(), $request->orderBy(), $request->pagination());

        return response()->json(FilterResponse::from($result, SubBrandResource::class)->toResponse());
    }
    public function store(StoreSubBrandRequest $request): JsonResponse
    {
        $SubBrand = $this->SubBrands->create($request->validated());

        return response()->json(new SubBrandResource($SubBrand), 201);
    }

    public function update(UpdateSubBrandRequest $request, int $id): JsonResponse
    {
        $SubBrand = $this->SubBrands->update($id, $request->validated());
        return response()->json(new SubBrandResource($SubBrand));
    }
    public function destroy(int $id): JsonResponse
    {
        $this->SubBrands->delete($id);

        return response()->json(null, 204);
    }
}
