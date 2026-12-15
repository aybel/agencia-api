<?php

namespace App\Http\Controllers;

use App\Http\Requests\Customer\FilterCustomerRequest;
use App\Http\Requests\Customer\StoreCustomerRequest;
use App\Http\Requests\Customer\UpdateCustomerRequest;
use App\Http\Resources\CustomerResource;
use App\Http\Responses\FilterResponse;
use App\Repositories\Customer\CustomerRepositoryInterface;
use Illuminate\Http\JsonResponse;

class CustomerController extends Controller
{
    public function __construct(private readonly CustomerRepositoryInterface $Customers) {}

    public function filter(FilterCustomerRequest $request): JsonResponse
    {
        $result = $this->Customers->filter($request->filters(), $request->orderBy(), $request->pagination());

        return response()->json(FilterResponse::from($result, CustomerResource::class)->toResponse());
    }

    public function store(StoreCustomerRequest $request): JsonResponse
    {
        $Customer = $this->Customers->create($request->validated());

        return response()->json(new CustomerResource($Customer), 201);
    }
    public function update(UpdateCustomerRequest $request, int $id): JsonResponse
    {
        $Customer = $this->Customers->update($request->validated(),$id);

        return response()->json(new CustomerResource($Customer));
    }
    public function destroy(int $id): JsonResponse
    {
        $this->Customers->delete($id);

        return response()->json(null, 204);
    }
}
