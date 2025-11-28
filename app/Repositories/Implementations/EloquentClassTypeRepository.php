<?php
namespace App\Repositories\Implementations;

use App\Models\ClassType;
use App\Repositories\Interfaces\ClassTypeRepositoryInterface;

class EloquentClassTypeRepository implements ClassTypeRepositoryInterface
{
    public function __construct(protected ClassType $model)
    {
    }

    public function all()
    {
        return $this->model->all();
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
