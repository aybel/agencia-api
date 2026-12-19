<?php

namespace App\Http\Controllers;

use App\Http\Requests\Part\FilterPartRequest;
use App\Http\Requests\Part\StorePartRequest;
use App\Http\Requests\Part\UpdatePartRequest;
use App\Http\Resources\PartResource;
use App\Http\Responses\FilterResponse;
use App\Repositories\Part\PartRepositoryInterface;
use Illuminate\Http\JsonResponse;

class PartController extends Controller
{
    public function __construct(private readonly PartRepositoryInterface $parts) {}

    /** Filtrado avanzado de refacciones. */
    public function filter(FilterPartRequest $request): JsonResponse
    {
        $result = $this->parts->filter($request->filters(), $request->orderBy(), $request->pagination());

        return response()->json(FilterResponse::from($result, PartResource::class)->toResponse());
    }

    public function store(StorePartRequest $request): JsonResponse
    {
        $part = $this->parts->create($request->validated());

        return response()->json(new PartResource($part), 201);
    }

    public function update(UpdatePartRequest $request, int $id): JsonResponse
    {
        $part = $this->parts->update($id, $request->validated());

        return response()->json(new PartResource($part));
    }

    public function destroy(int $id): JsonResponse
    {
        $this->parts->delete($id);

        return response()->json(null, 204);
    }
}
