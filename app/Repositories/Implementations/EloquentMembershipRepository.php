<?php
namespace App\Repositories\Implementations;

use App\Models\Membership;
use App\Repositories\Interfaces\MembershipRepositoryInterface;

class EloquentMembershipRepository implements MembershipRepositoryInterface
{
    public function __construct(protected Membership $model)
    {
    }

    public function paginate(array $params = [])
    {
        $query = $this->model->newQuery();

        if (!empty($params['search'])) {
            $s = $params['search'];
            $query->where('name', 'like', "%$s%");
        }

        $filters = $params['filters'] ?? [];
        if (isset($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (!empty($params['date_range']['start']) && !empty($params['date_range']['end'])) {
            $query->whereBetween('created_at', [$params['date_range']['start'], $params['date_range']['end']]);
        }

        $sortBy = $params['sort_by'] ?? 'created_at';
        $sortDir = $params['sort_direction'] ?? 'desc';
        $perPage = intval($params['per_page'] ?? 15);

        return $query->orderBy($sortBy, $sortDir)->paginate($perPage);
    }

    public function listByStatus($status)
    {
        return $this->model->where('status', $status)->select(['id','name','status'])->get();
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
