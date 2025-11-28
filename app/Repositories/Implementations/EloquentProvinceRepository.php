<?php
namespace App\Repositories\Implementations;

use App\Models\Province;
use App\Repositories\Interfaces\ProvinceRepositoryInterface;

class EloquentProvinceRepository implements ProvinceRepositoryInterface
{
    public function __construct(protected Province $model)
    {
    }

    public function paginate(array $params = [])
    {
        $query = $this->model->newQuery()->with(['state', 'districts']);

        if (!empty($params['search'])) {
            $s = $params['search'];
            $query->where('name', 'like', "%$s%");
        }

        if (!empty($params['filters']['state_id'])) {
            $query->where('state_id', $params['filters']['state_id']);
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
        return $this->model->with(['state','districts'])->findOrFail($id);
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
