<?php
namespace App\Services\Implementations;

use App\Repositories\Interfaces\ProvinceRepositoryInterface;
use App\Services\Interfaces\ProvinceServiceInterface;
use Illuminate\Support\Facades\DB;

class ProvinceService implements ProvinceServiceInterface
{
    public function __construct(protected ProvinceRepositoryInterface $repo)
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
