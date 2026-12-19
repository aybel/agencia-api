<?php

namespace App\Repositories\Part;

use App\Models\Part;
use App\Repositories\Concerns\AppliesStructuredFilters;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class PartRepository implements PartRepositoryInterface
{
    use AppliesStructuredFilters;

    public function __construct(private readonly Part $model) {}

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
            'sku',
            'name',
            'unit',
            'cost_mxn',
            'price_mxn',
            'stock',
            'is_active',
            'created_at',
            'updated_at',
        ];
    }

    public function create(array $data): Part
    {
        return $this->model->create($data);
    }

    public function update(int $id, array $data): Part
    {
        $part = $this->model->findOrFail($id);
        $part->fill($data);
        $part->save();

        return $part;
    }

    /** Borrado lógico: el modelo usa SoftDeletes, así que destroy solo marca deleted_at. */
    public function delete(int $id): bool
    {
        return $this->model->destroy($id) > 0;
    }
}
