<?php
namespace App\Repositories\Implementations;

use App\Models\Product;
use App\Repositories\Interfaces\ProductRepositoryInterface;

class EloquentProductRepository implements ProductRepositoryInterface
{
    public function all(array $filters = [])
    {
        $query = Product::with('creator');
        $this->applyFilters($query, $filters);
        return $query->get();
    }

    public function paginate(int $perPage = 15, array $filters = [])
    {
        $query = Product::with('creator');
        if (!empty($filters)) {
            $this->applyFilters($query, $filters);
        }
        return $query->paginate($perPage);
    }

    public function find(int $id)
    {
        return Product::with('creator')->findOrFail($id);
    }

    public function create(array $data)
    {
        return Product::create($data);
    }

    public function update(int $id, array $data)
    {
        $model = Product::findOrFail($id);
        $model->update($data);
        return $model;
    }

    public function delete(int $id): bool
    {
        $model = Product::findOrFail($id);
        return $model->delete();
    }

    public function listByStatus(bool $status)
    {
        return Product::with('creator')->where('status', $status)->get();
    }

    protected function applyFilters($query, array $filters)
    {
        if (!empty($filters['category'])) {
            $query->where('category', $filters['category']);
        }

        if (isset($filters['min_price'])) {
            $query->where('price', '>=', $filters['min_price']);
        }

        if (isset($filters['max_price'])) {
            $query->where('price', '<=', $filters['max_price']);
        }

        if (!empty($filters['created_by'])) {
            $query->where('created_by', $filters['created_by']);
        }

        if (isset($filters['status'])) {
            $query->where('status', (bool)$filters['status']);
        }

        if (!empty($filters['date_from'])) {
            $query->whereDate('created_at', '>=', $filters['date_from']);
        }

        if (!empty($filters['date_to'])) {
            $query->whereDate('created_at', '<=', $filters['date_to']);
        }
    }
}
