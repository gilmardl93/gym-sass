<?php
namespace App\Http\Controllers\Api\V1;

use App\Helpers\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\ClassTypeStoreRequest;
use App\Http\Requests\Api\V1\ClassTypeUpdateRequest;
use App\Services\Interfaces\ClassTypeServiceInterface;
use Illuminate\Http\Request;

class ClassTypeController extends Controller
{
    public function __construct(protected ClassTypeServiceInterface $service)
    {
        $this->middleware('auth:sanctum');
    }

    public function index()
    {
        $items = $this->service->all();
        return ApiResponse::success($items, 'Listado class types');
    }

    public function store(ClassTypeStoreRequest $request)
    {
        $row = $this->service->store($request->validated());
        return ApiResponse::success($row, 'Creado', 201);
    }

    public function show($id)
    {
        $row = $this->service->show($id);
        return ApiResponse::success($row, 'Detalle');
    }

    public function update(ClassTypeUpdateRequest $request, $id)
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
