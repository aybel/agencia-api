<?php

namespace App\Repositories\Brand;

use App\Models\Brand;
use App\Repositories\Brand\BrandRepositoryInterface;
use App\Repositories\Concerns\AppliesStructuredFilters;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class BrandRepository implements BrandRepositoryInterface
{
    use AppliesStructuredFilters;

    public function __construct(private readonly Brand $model) {}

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
            'created_at',
            'updated_at',
        ];
    }
    protected function getRelations(): array
    {
        return [

        ];
    }
    public function create(array $data): Brand
    {
        return $this->model->create($data);
    }
    public function update(int $id, array $data): Brand
    {
        $Brand = $this->model->findOrFail($id);
        $Brand->fill($data);
        $Brand->save();
        return $Brand;
    }
    public function delete(int $id): bool
    {
        return $this->model->destroy($id);
    }
}
