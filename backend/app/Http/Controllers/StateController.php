<?php

namespace App\Http\Controllers;

use App\Http\Requests\State\FilterStateRequest;
use App\Http\Resources\StateResource;
use App\Http\Responses\FilterResponse;
use App\Repositories\State\StateRepositoryInterface;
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
