<?php

namespace App\Repositories\Car;

use App\Models\Car;
use App\Repositories\Car\CarRepositoryInterface;
use App\Repositories\Concerns\AppliesStructuredFilters;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class CarRepository implements CarRepositoryInterface
{
    use AppliesStructuredFilters;

    public function __construct(private readonly Car $model) {}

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
            'sub_brand_id',
            'vehicle_type_id',
            'model_year',
            'mileage',
            'price_mxn',
            'status',
            'branch_id',
            'vin',
            'license_plate',
            'color',
            'created_at',
            'updated_at',
            'created_by_user_id',
            'updated_by_user_id'
        ];
    }
    protected function getRelations(): array
    {
        return [
            //Relacion a sucursal
            'branch:id,name,city_id',
            'branch.city:id,name',
            //Relacion con sub marca
            'subbrand:id,name,brand_id',
            'subbrand.brand:id,name',
            //Relacion con tipo de vehiculo
            'vehicletype:id,code,name',
            //Relacion con usuario que crea
            'usercreated:id,name',
            //Relacion con usuario que modifica
            'userupdated:id,name'
        ];
    }
    public function create(array $data): Car
    {
        return $this->model->create($data);
    }
    public function update(int $id, array $data): Car
    {
        $Car = $this->model->findOrFail($id);
        $Car->fill($data);
        $Car->save();
        return $Car;
    }
    public function delete(int $id): bool
    {
        return $this->model->destroy($id);
    }
}
