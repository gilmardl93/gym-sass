<?php
namespace App\Repositories\Implementations;

use App\Models\User;
use App\Repositories\Interfaces\UserRepositoryInterface;
use Illuminate\Support\Str;

class EloquentUserRepository implements UserRepositoryInterface
{
    public function __construct(protected User $model)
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
            $query->where(fn($q) =>
                $q->where('name', 'like', "%$s%")
                  ->orWhere('email', 'like', "%$s%")
                  ->orWhere('phone', 'like', "%$s%")
            );
        }

        $filters = $params['filters'] ?? [];
        if (!empty($filters['role'])) {
            $query->where('role', $filters['role']);
        }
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
        return $this->model->where('status', $status)->select(['id','name','email','status'])->get();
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
        $user = $this->find($id);
        $user->update($data);
        return $user;
    }

    public function delete(int $id): bool
    {
        $user = $this->find($id);
        return $user->delete();
    }
}
