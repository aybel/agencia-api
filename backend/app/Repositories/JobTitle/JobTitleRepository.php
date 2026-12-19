<?php

namespace App\Repositories\JobTitle;

use App\Models\JobTitle;
use App\Repositories\Concerns\AppliesStructuredFilters;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class JobTitleRepository implements JobTitleRepositoryInterface
{
    use AppliesStructuredFilters;

    public function __construct(private readonly JobTitle $model) {}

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
            'code',
            'name',
            'is_active',
            'created_at',
            'updated_at',
        ];
    }

    public function create(array $data): JobTitle
    {
        return $this->model->create($data);
    }

    public function update(int $id, array $data): JobTitle
    {
        $jobTitle = $this->model->findOrFail($id);
        $jobTitle->fill($data);
        $jobTitle->save();

        return $jobTitle;
    }
}
