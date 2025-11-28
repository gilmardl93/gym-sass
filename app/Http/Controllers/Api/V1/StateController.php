<?php
namespace App\Http\Controllers\Api\V1;

use App\Helpers\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\StateStoreRequest;
use App\Http\Requests\Api\V1\StateUpdateRequest;
use App\Services\Interfaces\StateServiceInterface;
use Illuminate\Http\Request;

class StateController extends Controller
{
    public function __construct(protected StateServiceInterface $service)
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
        ], 'Listado de states');
    }

    public function store(StateStoreRequest $request)
    {
        $state = $this->service->store($request->validated());
        return ApiResponse::success($state, 'Creado', 201);
    }

    public function show($id)
    {
        $state = $this->service->show($id);
        return ApiResponse::success($state, 'Detalle');
    }

    public function update(StateUpdateRequest $request, $id)
    {
        $state = $this->service->update($id, $request->validated());
        return ApiResponse::success($state, 'Actualizado');
    }

    public function destroy($id)
    {
        $this->service->delete($id);
        return ApiResponse::success(null, 'Eliminado', 204);
    }
}
