<?php
namespace App\Repositories\Implementations;

use App\Models\Country;
use App\Repositories\Interfaces\CountryRepositoryInterface;

class EloquentCountryRepository implements CountryRepositoryInterface
{
    public function __construct(protected Country $model)
    {
    }

    public function paginate(array $params = [])
    {
        $query = $this->model->newQuery();

        if (!empty($params['include'])) {
            $query->with(explode(',', $params['include']));
        }

        if (!empty($params['search'])) {
            $s = $params['search'];
            $query->where(fn($q) => $q->where('name', 'like', "%$s%")
                ->orWhere('iso_code', 'like', "%$s%"));
        }

        $filters = $params['filters'] ?? [];
        if (!empty($filters['country_name'])) {
            $query->where('name', $filters['country_name']);
        }

        if (!empty($params['date_range']['start']) && !empty($params['date_range']['end'])) {
            $query->whereBetween('created_at', [$params['date_range']['start'], $params['date_range']['end']]);
        }

        $sortBy = $params['sort_by'] ?? 'created_at';
        $sortDir = $params['sort_direction'] ?? 'desc';

        $perPage = intval($params['per_page'] ?? 15);

        return $query->orderBy($sortBy, $sortDir)->paginate($perPage);
    }

    public function find(int $id)
    {
        return $this->model->findOrFail($id);
    }

    public function create(array $data)
    {
        return $this->model->create($data);
    }

    public function update(int $id, array $data)
    {
        $model = $this->find($id);
        $model->update($data);
        return $model;
    }

    public function delete(int $id): bool
    {
        $model = $this->find($id);
        return $model->delete();
    }
}
