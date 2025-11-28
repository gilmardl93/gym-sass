<?php
namespace App\Repositories\Implementations;

use App\Models\GymService;
use App\Repositories\Interfaces\GymServiceRepositoryInterface;

class EloquentGymServiceRepository implements GymServiceRepositoryInterface
{
    public function all(array $filters = [])
    {
        $query = GymService::with('creator');
        $this->applyFilters($query, $filters);
        return $query->get();
    }

    public function paginate(int $perPage = 15, array $filters = [])
    {
        $query = GymService::with('creator');
        if (!empty($filters)) {
            $this->applyFilters($query, $filters);
        }
        return $query->paginate($perPage);
    }

    public function find(int $id)
    {
        return GymService::with('creator')->findOrFail($id);
    }

    public function create(array $data)
    {
        return GymService::create($data);
    }

    public function update(int $id, array $data)
    {
        $model = GymService::findOrFail($id);
        $model->update($data);
        return $model;
    }

    public function delete(int $id): bool
    {
        $model = GymService::findOrFail($id);
        return $model->delete();
    }

    public function listByStatus(bool $status)
    {
        return GymService::with('creator')->where('status', $status)->get();
    }

    protected function applyFilters($query, array $filters)
    {
        if (!empty($filters['min_price'])) {
            $query->where('price', '>=', $filters['min_price']);
        }

        if (!empty($filters['max_price'])) {
            $query->where('price', '<=', $filters['max_price']);
        }

        if (!empty($filters['duration_min'])) {
            $query->where('duration_minutes', '>=', $filters['duration_min']);
        }

        if (!empty($filters['duration_max'])) {
            $query->where('duration_minutes', '<=', $filters['duration_max']);
        }

        if (!empty($filters['created_by'])) {
            $query->where('created_by', $filters['created_by']);
        }

        if (isset($filters['status'])) {
            $query->where('status', (bool)$filters['status']);
        }

        if (!empty($filters['date_from'])) {
            $query->whereDate('created_at', '>=', $filters['date_from']);
        }

        if (!empty($filters['date_to'])) {
            $query->whereDate('created_at', '<=', $filters['date_to']);
        }
    }
}
