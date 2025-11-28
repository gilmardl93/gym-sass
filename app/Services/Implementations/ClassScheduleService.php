<?php
namespace App\Services\Implementations;

use App\Repositories\Interfaces\ClassScheduleRepositoryInterface;
use App\Services\Interfaces\ClassScheduleServiceInterface;
use Illuminate\Support\Facades\DB;

class ClassScheduleService implements ClassScheduleServiceInterface
{
    public function __construct(protected ClassScheduleRepositoryInterface $repo)
    {
    }

    public function list(array $params = [])
    {
        return $this->repo->paginate($params);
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
