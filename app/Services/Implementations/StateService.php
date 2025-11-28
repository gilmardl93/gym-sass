<?php
namespace App\Services\Implementations;

use App\Repositories\Interfaces\StateRepositoryInterface;
use App\Services\Interfaces\StateServiceInterface;
use Illuminate\Support\Facades\DB;

class StateService implements StateServiceInterface
{
    public function __construct(protected StateRepositoryInterface $repo)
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
