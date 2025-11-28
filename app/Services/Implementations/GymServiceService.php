<?php
namespace App\Services\Implementations;

use App\Services\Interfaces\GymServiceServiceInterface;
use App\Repositories\Interfaces\GymServiceRepositoryInterface;

class GymServiceService implements GymServiceServiceInterface
{
    public function __construct(protected GymServiceRepositoryInterface $repo)
    {
    }

    public function paginate(int $perPage = 15, array $filters = [])
    {
        return $this->repo->paginate($perPage, $filters);
    }

    public function all(array $filters = [])
    {
        return $this->repo->all($filters);
    }

    public function show(int $id)
    {
        return $this->repo->find($id);
    }

    public function store(array $data)
    {
        $this->validateBusinessRules($data);
        return $this->repo->create($data);
    }

    public function update(int $id, array $data)
    {
        $this->validateBusinessRules($data, $id);
        return $this->repo->update($id, $data);
    }

    public function delete(int $id): bool
    {
        return $this->repo->delete($id);
    }

    public function listByStatus(bool $status)
    {
        return $this->repo->listByStatus($status);
    }

    protected function validateBusinessRules(array $data, ?int $id = null)
    {
        if (isset($data['price']) && $data['price'] < 0) {
            throw new \InvalidArgumentException('Price must be >= 0');
        }

        if (isset($data['duration_minutes']) && $data['duration_minutes'] < 0) {
            throw new \InvalidArgumentException('Duration must be >= 0');
        }
    }
}
