<?php
namespace App\Repositories\Implementations;

use App\Models\State;
use App\Repositories\Interfaces\StateRepositoryInterface;

class EloquentStateRepository implements StateRepositoryInterface
{
    public function __construct(protected State $model)
    {
    }

    public function paginate(array $params = [])
    {
        $query = $this->model->newQuery()->with(['country', 'provinces']);

        if (!empty($params['search'])) {
            $s = $params['search'];
            $query->where('name', 'like', "%$s%");
        }

        if (!empty($params['filters']['country_id'])) {
            $query->where('country_id', $params['filters']['country_id']);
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
        return $this->model->with(['country','provinces'])->findOrFail($id);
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
