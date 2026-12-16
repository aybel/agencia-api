<?php

namespace App\Repositories\SubBrand;

use App\Models\SubBrand;
use App\Repositories\SubBrand\SubBrandRepositoryInterface;
use App\Repositories\Concerns\AppliesStructuredFilters;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class SubBrandRepository implements SubBrandRepositoryInterface
{
    use AppliesStructuredFilters;

    public function __construct(private readonly SubBrand $model) {}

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
            'brand_id',
            'created_at',
            'updated_at',
        ];
    }
    protected function getRelations(): array
    {
        return [
            'brand:id,name', //Relacion a marca
        ];
    }
    public function create(array $data): SubBrand
    {
        return $this->model->create($data);
    }
    public function update(int $id, array $data): SubBrand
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
