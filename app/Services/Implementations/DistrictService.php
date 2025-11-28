<?php
namespace App\Services\Implementations;

use App\Repositories\Interfaces\DistrictRepositoryInterface;
use App\Services\Interfaces\DistrictServiceInterface;
use Illuminate\Support\Facades\DB;

class DistrictService implements DistrictServiceInterface
{
    public function __construct(protected DistrictRepositoryInterface $repo)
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
