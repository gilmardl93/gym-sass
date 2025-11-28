<?php
namespace App\Http\Controllers\Api\V1;

use App\Helpers\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\ProvinceStoreRequest;
use App\Http\Requests\Api\V1\ProvinceUpdateRequest;
use App\Services\Interfaces\ProvinceServiceInterface;
use Illuminate\Http\Request;

class ProvinceController extends Controller
{
    public function __construct(protected ProvinceServiceInterface $service)
    {
        $this->middleware('auth:sanctum');
    }

    public function index(Request $request)
    {
        $paginator = $this->service->list($request->all());

        return ApiResponse::success([
            'items' => $paginator->items(),
            'meta' => [
                'total' => $paginator->total(),
                'per_page' => $paginator->perPage(),
                'current_page' => $paginator->currentPage(),
                'last_page' => $paginator->lastPage(),
            ],
        ], 'Listado de provinces');
    }

    public function store(ProvinceStoreRequest $request)
    {
        $row = $this->service->store($request->validated());
        return ApiResponse::success($row, 'Creado', 201);
    }

    public function show($id)
    {
        $row = $this->service->show($id);
        return ApiResponse::success($row, 'Detalle');
    }

    public function update(ProvinceUpdateRequest $request, $id)
    {
        $row = $this->service->update($id, $request->validated());
        return ApiResponse::success($row, 'Actualizado');
    }

    public function destroy($id)
    {
        $this->service->delete($id);
        return ApiResponse::success(null, 'Eliminado', 204);
    }
}
