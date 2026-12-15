<?php

namespace App\Repositories\Branch;

use App\Models\Branch;
use App\Repositories\Branch\BranchRepositoryInterface;
use App\Repositories\Concerns\AppliesStructuredFilters;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class BranchRepository implements BranchRepositoryInterface
{
    use AppliesStructuredFilters;

    public function __construct(private readonly Branch $model) {}

    public function filter(array $filters = [], ?array $orderBy = null, ?array $pagination = null): LengthAwarePaginator|Collection
    {
        $query = $this->applyFilters($this->model->newQuery(), $filters);
        $query = $this->applyRelations($query);
        $query = $this->applyOrderBy($query, $orderBy);

        return $this->paginateOrGet($query, $pagination);
    }

    /** @return list<string> */
    protected function getAllowedFilterFields(): array
    {
        return [
            'id',
            'name',
            'city_id',
            'address',
            'created_at',
            'updated_at',
        ];
    }
    protected function getRelations(): array
    {
        return [
            'city:id,name,code,state_id', //Relacion a ciudad
            'city.state:id,name,code,short_name', //Relacion de estado de la ciudad
        ];
    }
    public function create(array $data): Branch
    {
        return $this->model->create($data);
    }
    public function update(int $id, array $data): Branch
    {
        $branch = $this->model->findOrFail($id);
        $branch->fill($data);
        $branch->save();
        return $branch;
    }
    public function delete(int $id): bool
    {
        return $this->model->destroy($id);
    }
}
