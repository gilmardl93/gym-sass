<?php
namespace App\Services\Implementations;

use App\Services\Interfaces\SaleServiceInterface;
use App\Repositories\Interfaces\SaleRepositoryInterface;
use App\Repositories\Interfaces\SaleItemRepositoryInterface;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

class SaleService implements SaleServiceInterface
{
    public function __construct(protected SaleRepositoryInterface $repo, protected SaleItemRepositoryInterface $itemRepo)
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
        // Validate items and totals
        $items = $data['items'] ?? [];
        if (empty($items) || !is_array($items)) {
            throw new \InvalidArgumentException('Items are required');
        }

        DB::beginTransaction();
        try {
            $saleData = Arr::only($data, ['customer_id','user_id','payment_status','sale_type']);
            $sale = $this->repo->create(array_merge($saleData, ['total' => 0]));

            $total = 0;
            foreach ($items as $it) {
                $quantity = $it['quantity'] ?? 1;
                $unit = $it['unit_price'] ?? 0;
                $lineTotal = $quantity * $unit;
                $total += $lineTotal;

                $this->itemRepo->create(array_merge($it, ['sale_id' => $sale->id]));
            }

            $sale->update(['total' => $total]);

            DB::commit();
            return $this->repo->find($sale->id);
        } catch (\Throwable $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function update(int $id, array $data)
    {
        // Simple strategy: update sale fields and replace items if provided
        DB::beginTransaction();
        try {
            $items = $data['items'] ?? null;
            $sale = $this->repo->update($id, Arr::only($data, ['customer_id','user_id','payment_status','sale_type']));

            if (is_array($items)) {
                // delete existing
                foreach ($sale->items as $existing) {
                    $this->itemRepo->delete($existing->id);
                }

                $total = 0;
                foreach ($items as $it) {
                    $quantity = $it['quantity'] ?? 1;
                    $unit = $it['unit_price'] ?? 0;
                    $lineTotal = $quantity * $unit;
                    $total += $lineTotal;
                    $this->itemRepo->create(array_merge($it, ['sale_id' => $sale->id]));
                }
                $sale->update(['total' => $total]);
            }

            DB::commit();
            return $this->repo->find($sale->id);
        } catch (\Throwable $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function delete(int $id): bool
    {
        return $this->repo->delete($id);
    }
}
