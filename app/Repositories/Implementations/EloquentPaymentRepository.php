<?php
namespace App\Repositories\Implementations;

use App\Models\Payment;
use App\Repositories\Interfaces\PaymentRepositoryInterface;

class EloquentPaymentRepository implements PaymentRepositoryInterface
{
    public function all(array $filters = [])
    {
        $query = Payment::with('sale');
        $this->applyFilters($query, $filters);
        return $query->get();
    }

    public function paginate(int $perPage = 15, array $filters = [])
    {
        $query = Payment::with('sale');
        if (!empty($filters)) {
            $this->applyFilters($query, $filters);
        }
        return $query->paginate($perPage);
    }

    public function find(int $id)
    {
        return Payment::with('sale')->findOrFail($id);
    }

    public function create(array $data)
    {
        return Payment::create($data);
    }

    public function update(int $id, array $data)
    {
        $model = Payment::findOrFail($id);
        $model->update($data);
        return $model;
    }

    public function delete(int $id): bool
    {
        $model = Payment::findOrFail($id);
        return $model->delete();
    }

    protected function applyFilters($query, array $filters)
    {
        if (!empty($filters['sale_id'])) {
            $query->where('sale_id', $filters['sale_id']);
        }

        if (!empty($filters['method'])) {
            $query->where('method', $filters['method']);
        }

        if (isset($filters['min_amount'])) {
            $query->where('amount', '>=', $filters['min_amount']);
        }

        if (isset($filters['max_amount'])) {
            $query->where('amount', '<=', $filters['max_amount']);
        }

        if (!empty($filters['date_from'])) {
            $query->whereDate('created_at', '>=', $filters['date_from']);
        }

        if (!empty($filters['date_to'])) {
            $query->whereDate('created_at', '<=', $filters['date_to']);
        }
    }
}
