<?php
namespace App\Http\Controllers\Api\V1;

use App\Helpers\ApiResponse;
use App\Http\Controllers\Controller;
use App\Services\Interfaces\SaleItemServiceInterface;
use Illuminate\Http\Request;

class SaleItemController extends Controller
{
    public function __construct(protected SaleItemServiceInterface $service)
    {
        $this->middleware('auth:sanctum');
    }

    public function index(Request $request)
    {
        $perPage = (int) $request->get('per_page', 15);
        $filters = $request->only(['sale_id','product_id','service_id']);
        $items = $this->service->paginate($perPage, $filters);
        return ApiResponse::success($items, 'Listado paginado sale items');
    }

    public function show($id)
    {
        $row = $this->service->show($id);
        return ApiResponse::success($row, 'Detalle sale item');
    }

    public function store(Request $request)
    {
        $data = $request->all();
        $row = $this->service->store($data);
        return ApiResponse::success($row, 'Sale item creado', 201);
    }

    public function update(Request $request, $id)
    {
        $row = $this->service->update($id, $request->all());
        return ApiResponse::success($row, 'Sale item actualizado');
    }

    public function destroy($id)
    {
        $this->service->delete($id);
        return ApiResponse::success(null, 'Sale item eliminado', 204);
    }
}
