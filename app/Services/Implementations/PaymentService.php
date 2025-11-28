<?php
namespace App\Services\Implementations;

use App\Services\Interfaces\PaymentServiceInterface;
use App\Repositories\Interfaces\PaymentRepositoryInterface;

class PaymentService implements PaymentServiceInterface
{
    protected array $allowedMethods = ['cash','card','transfer','yape','plin'];

    public function __construct(protected PaymentRepositoryInterface $repo)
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
        if (!isset($data['sale_id']) || empty($data['sale_id'])) {
            throw new \InvalidArgumentException('sale_id is required');
        }

        if (!isset($data['amount']) || $data['amount'] <= 0) {
            throw new \InvalidArgumentException('amount must be greater than 0');
        }

        if (!empty($data['method']) && !in_array($data['method'], $this->allowedMethods, true)) {
            throw new \InvalidArgumentException('Invalid payment method');
        }
    }
}
