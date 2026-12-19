<?php

namespace App\Http\Controllers;

use App\Http\Requests\JobTitle\FilterJobTitleRequest;
use App\Http\Requests\JobTitle\StoreJobTitleRequest;
use App\Http\Requests\JobTitle\UpdateJobTitleRequest;
use App\Http\Resources\JobTitleResource;
use App\Http\Responses\FilterResponse;
use App\Repositories\JobTitle\JobTitleRepositoryInterface;
use Illuminate\Http\JsonResponse;

class JobTitleController extends Controller
{
    public function __construct(private readonly JobTitleRepositoryInterface $jobTitles) {}

    /** Filtrado avanzado de puestos. */
    public function filter(FilterJobTitleRequest $request): JsonResponse
    {
        $result = $this->jobTitles->filter($request->filters(), $request->orderBy(), $request->pagination());

        return response()->json(FilterResponse::from($result, JobTitleResource::class)->toResponse());
    }

    public function store(StoreJobTitleRequest $request): JsonResponse
    {
        $jobTitle = $this->jobTitles->create($request->validated());

        return response()->json(new JobTitleResource($jobTitle), 201);
    }

    public function update(UpdateJobTitleRequest $request, int $id): JsonResponse
    {
        $jobTitle = $this->jobTitles->update($id, $request->validated());

        return response()->json(new JobTitleResource($jobTitle));
    }
}
