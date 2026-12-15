<?php

namespace App\Http\Controllers;

use App\Http\Requests\City\FilterCityRequest;
use App\Http\Resources\CityResource;
use App\Http\Responses\FilterResponse;
use App\Repositories\City\CityRepositoryInterface;
use Illuminate\Http\JsonResponse;

class CityController extends Controller
{
    public function __construct(private readonly CityRepositoryInterface $cities) {}

    /** Filtrado avanzado de autos. */
    public function filter(FilterCityRequest $request): JsonResponse
    {
        $result = $this->cities->filter($request->filters(), $request->orderBy(), $request->pagination());

        return response()->json(FilterResponse::from($result, CityResource::class)->toResponse());
    }
}
