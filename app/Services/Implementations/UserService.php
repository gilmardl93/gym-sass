<?php
namespace App\Services\Implementations;

use App\Repositories\Interfaces\UserRepositoryInterface;
use App\Services\Interfaces\UserServiceInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserService implements UserServiceInterface
{
    public function __construct(protected UserRepositoryInterface $repo)
    {
    }

    public function list(array $params = [])
    {
        return $this->repo->paginate($params);
    }

    public function listByStatus($status)
    {
        return $this->repo->listByStatus($status);
    }

    public function show(int $id)
    {
        return $this->repo->find($id);
    }

    public function store(array $data)
    {
        return DB::transaction(function () use ($data) {
            if (!empty($data['password'])) {
                $data['password'] = Hash::make($data['password']);
            }
            return $this->repo->create($data);
        });
    }

    public function update(int $id, array $data)
    {
        return DB::transaction(function () use ($id, $data) {
            if (!empty($data['password'])) {
                $data['password'] = Hash::make($data['password']);
            } else {
                unset($data['password']);
            }
            return $this->repo->update($id, $data);
        });
    }

    public function delete(int $id): bool
    {
        return DB::transaction(function () use ($id) {
            return $this->repo->delete($id);
        });
    }
}
