<?php

namespace App\Repositories\City;

use App\Models\City;
use App\Repositories\City\CityRepositoryInterface;
use App\Repositories\Concerns\AppliesStructuredFilters;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class CityRepository implements CityRepositoryInterface
{
    use AppliesStructuredFilters;

    /**
     * Create a new class instance.
     */
    public function __construct(private readonly City $model)
    {
        //
    }

    public function filter(
        array $filters = [],
        ?array $orderBy = null,
        ?array $pagination = null
    ): LengthAwarePaginator|Collection {
        $query = $this->applyFilters($this->model->newQuery(), $filters);
        $query = $this->applyRelations($query);
        $query = $this->applyOrderBy($query, $orderBy);

        return $this->paginateOrGet($query, $pagination);
    }

    /** @return list<string> */
    protected function getAllowedFilterFields(): array
    {
        return ['id', 'state_id', 'code', 'name', 'created_at', 'updated_at'];
    }

    protected function getRelations(): array
    {
        return [
            'state:id,name,code,short_name',
        ];
    }
}
