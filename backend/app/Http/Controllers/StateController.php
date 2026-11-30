<?php

namespace App\Http\Controllers;

use App\Http\Requests\FilterStateRequest;
use App\Http\Resources\StateResource;
use App\Http\Responses\FilterResponse;
use App\Repositories\StateRepositoryInterface;
use Illuminate\Http\JsonResponse;

class StateController extends Controller
{
    public function __construct(private readonly StateRepositoryInterface $states) {}

    public function filter(FilterStateRequest $request): JsonResponse
    {
        $result = $this->states->filter($request->filters(), $request->orderBy(), $request->pagination());

        return response()->json(FilterResponse::from($result, StateResource::class)->toResponse());
    }
}
