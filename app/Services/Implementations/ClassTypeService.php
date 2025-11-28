<?php
namespace App\Services\Implementations;

use App\Repositories\Interfaces\ClassTypeRepositoryInterface;
use App\Services\Interfaces\ClassTypeServiceInterface;
use Illuminate\Support\Facades\DB;

class ClassTypeService implements ClassTypeServiceInterface
{
    public function __construct(protected ClassTypeRepositoryInterface $repo)
    {
    }

    public function all()
    {
        return $this->repo->all();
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
