<?php

namespace App\Repositories\State;

use App\Models\State;
use App\Repositories\Concerns\AppliesStructuredFilters;
use App\Repositories\State\StateRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class StateRepository implements StateRepositoryInterface
{
    use AppliesStructuredFilters;

    /**
     * Create a new class instance.
     */
    public function __construct(private readonly State $model)
    {
        //
    }

    public function filter(array $filters = [], ?array $orderBy = null, ?array $pagination = null): LengthAwarePaginator|Collection
    {
        $query = $this->applyFilters($this->model->newQuery(), $filters);
        $query = $this->applyOrderBy($query, $orderBy);

        return $this->paginateOrGet($query, $pagination);
    }

    /** @return list<string> */
    protected function getAllowedFilterFields(): array
    {
        return ['id', 'code', 'short_name', 'name', 'created_at', 'updated_at'];
    }
}
