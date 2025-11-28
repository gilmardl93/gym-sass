<?php
namespace App\Http\Controllers\Api\V1;

use App\Helpers\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\UserStoreRequest;
use App\Http\Requests\Api\V1\UserUpdateRequest;
use App\Services\Interfaces\UserServiceInterface;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function __construct(protected UserServiceInterface $service)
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
        ], 'Listado de users');
    }

    public function listByStatus(Request $request)
    {
        $status = $request->query('status', 1);
        $items = $this->service->listByStatus($status);
        return ApiResponse::success($items, 'Lista por status');
    }

    public function store(UserStoreRequest $request)
    {
        $user = $this->service->store($request->validated());
        return ApiResponse::success($user, 'Creado', 201);
    }

    public function show($id)
    {
        $user = $this->service->show($id);
        return ApiResponse::success($user, 'Detalle');
    }

    public function update(UserUpdateRequest $request, $id)
    {
        $user = $this->service->update($id, $request->validated());
        return ApiResponse::success($user, 'Actualizado');
    }

    public function destroy($id)
    {
        $this->service->delete($id);
        return ApiResponse::success(null, 'Eliminado', 204);
    }
}
