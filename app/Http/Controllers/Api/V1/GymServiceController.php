<?php
namespace App\Http\Controllers\Api\V1;

use App\Helpers\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\GymServiceStoreRequest;
use App\Http\Requests\Api\V1\GymServiceUpdateRequest;
use App\Services\Interfaces\GymServiceServiceInterface;
use Illuminate\Http\Request;

class GymServiceController extends Controller
{
    public function __construct(protected GymServiceServiceInterface $service)
    {
        $this->middleware('auth:sanctum');
    }

    public function index(Request $request)
    {
        $perPage = (int) $request->get('per_page', 15);
        $filters = $request->only(['min_price','max_price','duration_min','duration_max','created_by','status','date_from','date_to']);
        $items = $this->service->paginate($perPage, $filters);
        return ApiResponse::success($items, 'Listado paginado servicios');
    }

    public function store(GymServiceStoreRequest $request)
    {
        $data = $request->validated();
        $data['created_by'] = auth()->id();
        $row = $this->service->store($data);
        return ApiResponse::success($row, 'Servicio creado', 201);
    }

    public function show($id)
    {
        $row = $this->service->show($id);
        return ApiResponse::success($row, 'Detalle servicio');
    }

    public function update(GymServiceUpdateRequest $request, $id)
    {
        $row = $this->service->update($id, $request->validated());
        return ApiResponse::success($row, 'Servicio actualizado');
    }

    public function destroy($id)
    {
        $this->service->delete($id);
        return ApiResponse::success(null, 'Servicio eliminado', 204);
    }

    public function listByStatus(Request $request)
    {
        $status = filter_var($request->get('status', true), FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
        if (is_null($status)) {
            return ApiResponse::error('Invalid status parameter', 400);
        }
        $items = $this->service->listByStatus($status);
        return ApiResponse::success($items, 'Listado por status');
    }
}
