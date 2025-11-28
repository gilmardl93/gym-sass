<?php
namespace App\Repositories\Implementations;

use App\Models\SaleItem;
use App\Repositories\Interfaces\SaleItemRepositoryInterface;

class EloquentSaleItemRepository implements SaleItemRepositoryInterface
{
    public function all(array $filters = [])
    {
        $query = SaleItem::with(['sale','product','service']);
        $this->applyFilters($query, $filters);
        return $query->get();
    }

    public function paginate(int $perPage = 15, array $filters = [])
    {
        $query = SaleItem::with(['sale','product','service']);
        if (!empty($filters)) {
            $this->applyFilters($query, $filters);
        }
        return $query->paginate($perPage);
    }

    public function find(int $id)
    {
        return SaleItem::with(['sale','product','service'])->findOrFail($id);
    }

    public function create(array $data)
    {
        return SaleItem::create($data);
    }

    public function update(int $id, array $data)
    {
        $model = SaleItem::findOrFail($id);
        $model->update($data);
        return $model;
    }

    public function delete(int $id): bool
    {
        $model = SaleItem::findOrFail($id);
        return $model->delete();
    }

    protected function applyFilters($query, array $filters)
    {
        if (!empty($filters['sale_id'])) {
            $query->where('sale_id', $filters['sale_id']);
        }

        if (!empty($filters['product_id'])) {
            $query->where('product_id', $filters['product_id']);
        }

        if (!empty($filters['service_id'])) {
            $query->where('service_id', $filters['service_id']);
        }
    }
}
