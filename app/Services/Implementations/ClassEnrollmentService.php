<?php
namespace App\Services\Implementations;

use App\Services\Interfaces\ClassEnrollmentServiceInterface;
use App\Repositories\Interfaces\ClassEnrollmentRepositoryInterface;
use Illuminate\Support\Arr;

class ClassEnrollmentService implements ClassEnrollmentServiceInterface
{
    public function __construct(protected ClassEnrollmentRepositoryInterface $repo)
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

    protected function validate(array $data, ?int $id = null)
    {
        if (!empty($data['enrollment_date'])) {
            // basic validation: date format
            $d = strtotime($data['enrollment_date']);
            if ($d === false) {
                throw new \InvalidArgumentException('Invalid enrollment_date');
            }
        }
    }
}
