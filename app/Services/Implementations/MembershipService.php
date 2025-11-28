<?php
namespace App\Services\Implementations;

use App\Repositories\Interfaces\MembershipRepositoryInterface;
use App\Services\Interfaces\MembershipServiceInterface;
use Illuminate\Support\Facades\DB;

class MembershipService implements MembershipServiceInterface
{
    public function __construct(protected MembershipRepositoryInterface $repo)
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
        return DB::transaction(fn() => $this->repo->create($data));
    }

    public function update(int $id, array $data)
    {
        return DB::transaction(fn() => $this->repo->update($id, $data));
    }

    public function delete(int $id): bool
    {
        return DB::transaction(fn() => $this->repo->delete($id));
    }
}
