<?php

namespace App\Repositories\VehicleType;

use App\Models\VehicleType;
use App\Repositories\VehicleType\VehicleTypeRepositoryInterface;
use App\Repositories\Concerns\AppliesStructuredFilters;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class VehicleTypeRepository implements VehicleTypeRepositoryInterface
{
    use AppliesStructuredFilters;
    public function __construct(private readonly VehicleType $model) {}
    protected function getAllowedFilterFields(): array
    {
        return [
            'id',
            'code',
            'name',
            'is_active',
            'created_at',
            'updated_at',
        ];
    }
    public function filter(array $filters = [], ?array $orderBy = null, ?array $pagination = null): LengthAwarePaginator|Collection
    {
        $query = $this->applyFilters($this->model->newQuery(), $filters);
        $query = $this->applyRelations($query);
        $query = $this->applyOrderBy($query, $orderBy);

        return $this->paginateOrGet($query, $pagination);
    }
    public function create(array $data): VehicleType
    {
        return $this->model->create($data);
    }
    public function update(array $data, int $id): VehicleType
    {
        $resp = $this->model->findOrFail($id);
        $resp->fill($data);
        $resp->save();
        return $resp;
    }
    public function delete(int $id): Bool
    {
        return $this->model->destroy($id);
    }
}
