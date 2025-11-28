<?php
namespace App\Repositories\Implementations;

use App\Models\Sale;
use App\Repositories\Interfaces\SaleRepositoryInterface;
use Illuminate\Support\Arr;

class EloquentSaleRepository implements SaleRepositoryInterface
{
    public function all(array $filters = [])
    {
        $query = Sale::with(['customer','user','items.product','items.service']);
        $this->applyFilters($query, $filters);
        return $query->get();
    }

    public function paginate(int $perPage = 15, array $filters = [])
    {
        $query = Sale::with(['customer','user','items.product','items.service']);
        if (!empty($filters)) {
            $this->applyFilters($query, $filters);
        }
        return $query->paginate($perPage);
    }

    public function find(int $id)
    {
        return Sale::with(['customer','user','items.product','items.service'])->findOrFail($id);
    }

    public function create(array $data)
    {
        return Sale::create(Arr::except($data, ['items']));
    }

    public function update(int $id, array $data)
    {
        $model = Sale::findOrFail($id);
        $model->update(Arr::except($data, ['items']));
        return $model;
    }

    public function delete(int $id): bool
    {
        $model = Sale::findOrFail($id);
        return $model->delete();
    }

    protected function applyFilters($query, array $filters)
    {
        if (!empty($filters['customer_id'])) {
            $query->where('customer_id', $filters['customer_id']);
        }

        if (!empty($filters['user_id'])) {
            $query->where('user_id', $filters['user_id']);
        }

        if (!empty($filters['payment_status'])) {
            $query->where('payment_status', $filters['payment_status']);
        }

        if (!empty($filters['sale_type'])) {
            $query->where('sale_type', $filters['sale_type']);
        }

        if (isset($filters['min_total'])) {
            $query->where('total', '>=', $filters['min_total']);
        }

        if (isset($filters['max_total'])) {
            $query->where('total', '<=', $filters['max_total']);
        }

        if (!empty($filters['date_from'])) {
            $query->whereDate('created_at', '>=', $filters['date_from']);
        }

        if (!empty($filters['date_to'])) {
            $query->whereDate('created_at', '<=', $filters['date_to']);
        }
    }
}
