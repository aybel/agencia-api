<?php

namespace App\Http\Controllers;

use App\Http\Requests\FilterBranchRequest;
use App\Http\Requests\StoreBranchRequest;
use App\Http\Requests\UpdateBranchRequest;
use App\Http\Resources\BranchResource;
use App\Http\Responses\FilterResponse;
use App\Repositories\BranchRepositoryInterface;
use Illuminate\Http\JsonResponse;

class BranchController extends Controller
{
    public function __construct(private readonly BranchRepositoryInterface $Branchs) {}

    /** Filtrado avanzado de sucursales. */
    public function filter(FilterBranchRequest $request): JsonResponse
    {
        $result = $this->Branchs->filter($request->filters(), $request->orderBy(), $request->pagination());

        return response()->json(FilterResponse::from($result, BranchResource::class)->toResponse());
    }

    public function store(StoreBranchRequest $request): JsonResponse
    {
        $Branch = $this->Branchs->create($request->validated());

        return response()->json(new BranchResource($Branch), 201);
    }
    public function update(UpdateBranchRequest $request, int $id): JsonResponse
    {
        $Branch = $this->Branchs->update($id, $request->validated());

        return response()->json(new BranchResource($Branch));
    }
    public function destroy(int $id): JsonResponse
    {
        $this->Branchs->delete($id);

        return response()->json(null, 204);
    }
}
