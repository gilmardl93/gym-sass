<?php
namespace App\Services\Implementations;

use App\Repositories\Interfaces\CountryRepositoryInterface;
use App\Services\Interfaces\CountryServiceInterface;
use Illuminate\Support\Facades\DB;

class CountryService implements CountryServiceInterface
{
    public function __construct(protected CountryRepositoryInterface $repo)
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
        return DB::transaction(function () use ($data) {
            return $this->repo->create($data);
        });
    }

    public function update(int $id, array $data)
    {
        return DB::transaction(function () use ($id, $data) {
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
