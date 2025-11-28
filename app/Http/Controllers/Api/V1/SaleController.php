<?php
namespace App\Http\Controllers\Api\V1;

use App\Helpers\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\SaleStoreRequest;
use App\Http\Requests\Api\V1\SaleUpdateRequest;
use App\Services\Interfaces\SaleServiceInterface;
use Illuminate\Http\Request;

class SaleController extends Controller
{
    public function __construct(protected SaleServiceInterface $service)
    {
        $this->middleware('auth:sanctum');
    }

    public function index(Request $request)
    {
        $perPage = (int) $request->get('per_page', 15);
        $filters = $request->only(['customer_id','user_id','payment_status','sale_type','min_total','max_total','date_from','date_to']);
        $items = $this->service->paginate($perPage, $filters);
        return ApiResponse::success($items, 'Listado paginado ventas');
    }

    public function store(SaleStoreRequest $request)
    {
        $data = $request->validated();
        $data['user_id'] = $data['user_id'] ?? auth()->id();
        $row = $this->service->store($data);
        return ApiResponse::success($row, 'Venta creada', 201);
    }

    public function show($id)
    {
        $row = $this->service->show($id);
        return ApiResponse::success($row, 'Detalle venta');
    }

    public function update(SaleUpdateRequest $request, $id)
    {
        $row = $this->service->update($id, $request->validated());
        return ApiResponse::success($row, 'Venta actualizada');
    }

    public function destroy($id)
    {
        $this->service->delete($id);
        return ApiResponse::success(null, 'Venta eliminada', 204);
    }
}
