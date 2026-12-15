<?php

namespace App\Repositories\Customer;

use App\Models\Customer;
use App\Repositories\Customer\CustomerRepositoryInterface;
use App\Repositories\Concerns\AppliesStructuredFilters;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class CustomerRepository implements CustomerRepositoryInterface
{
    use AppliesStructuredFilters;

    public function __construct(private readonly Customer $model) {}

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
            'first_name',
            'last_name',
            'phone',
            'email',
            'city_id',
            'registration_date',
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
    public function create(array $data): Customer
    {
        return $this->model->create($data);
    }
    public function update(array $data, int $id): Customer
    {
        $customer = $this->model->findOrFail($id);
        $customer->fill($data);
        $customer->save();
        return $customer;
    }
    public function delete(int $id): bool
    {
         return $this->model->destroy($id);
    }
}

