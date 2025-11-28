<?php
namespace App\Services\Implementations;

use App\Services\Interfaces\CustomerMembershipServiceInterface;
use App\Repositories\Interfaces\CustomerMembershipRepositoryInterface;
use Illuminate\Support\Arr;

class CustomerMembershipService implements CustomerMembershipServiceInterface
{
    public function __construct(protected CustomerMembershipRepositoryInterface $repo)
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
        $this->validate($data);
        return $this->repo->create($data);
    }

    public function update(int $id, array $data)
    {
        $this->validate($data, $id);
        return $this->repo->update($id, $data);
    }

    public function delete(int $id): bool
    {
        return $this->repo->delete($id);
    }

    public function listByStatus(string $status)
    {
        return $this->repo->listByStatus($status);
    }

    protected function validate(array $data, ?int $id = null)
    {
        if (!empty($data['end_date']) && !empty($data['start_date'])) {
            if (strtotime($data['end_date']) < strtotime($data['start_date'])) {
                throw new \InvalidArgumentException('end_date must be after start_date');
            }
        }

        if (!empty($data['status'])) {
            $allowed = ['active','expired','cancelled'];
            if (!in_array($data['status'], $allowed, true)) {
                throw new \InvalidArgumentException('Invalid status');
            }
        }
    }
}
