<?php
namespace App\Repositories\Implementations;

use App\Models\CustomerMembership;
use App\Repositories\Interfaces\CustomerMembershipRepositoryInterface;

class EloquentCustomerMembershipRepository implements CustomerMembershipRepositoryInterface
{
    public function all(array $filters = [])
    {
        $query = CustomerMembership::with(['customer','membership','sale']);
        $this->applyFilters($query, $filters);
        return $query->get();
    }

    public function paginate(int $perPage = 15, array $filters = [])
    {
        $query = CustomerMembership::with(['customer','membership','sale']);
        if (!empty($filters)) {
            $this->applyFilters($query, $filters);
        }
        return $query->paginate($perPage);
    }

    public function find(int $id)
    {
        return CustomerMembership::with(['customer','membership','sale'])->findOrFail($id);
    }

    public function create(array $data)
    {
        return CustomerMembership::create($data);
    }

    public function update(int $id, array $data)
    {
        $model = CustomerMembership::findOrFail($id);
        $model->update($data);
        return $model;
    }

    public function delete(int $id): bool
    {
        $model = CustomerMembership::findOrFail($id);
        return $model->delete();
    }

    public function listByStatus(string $status)
    {
        return CustomerMembership::with(['customer','membership','sale'])->where('status', $status)->get();
    }

    protected function applyFilters($query, array $filters)
    {
        if (!empty($filters['customer_id'])) {
            $query->where('customer_id', $filters['customer_id']);
        }

        if (!empty($filters['membership_id'])) {
            $query->where('membership_id', $filters['membership_id']);
        }

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (!empty($filters['date_from'])) {
            $query->whereDate('start_date', '>=', $filters['date_from']);
        }

        if (!empty($filters['date_to'])) {
            $query->whereDate('end_date', '<=', $filters['date_to']);
        }
    }
}
