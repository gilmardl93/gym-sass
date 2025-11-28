<?php
namespace App\Http\Controllers\Api\V1;

use App\Helpers\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\ClassScheduleStoreRequest;
use App\Http\Requests\Api\V1\ClassScheduleUpdateRequest;
use App\Services\Interfaces\ClassScheduleServiceInterface;
use Illuminate\Http\Request;

class ClassScheduleController extends Controller
{
    public function __construct(protected ClassScheduleServiceInterface $service)
    {
        $this->middleware('auth:sanctum');
    }

    public function index(Request $request)
    {
        $items = $this->service->all($request->all());
        return ApiResponse::success($items, 'Listado schedules');
    }

    public function store(ClassScheduleStoreRequest $request)
    {
        $row = $this->service->store($request->validated());
        return ApiResponse::success($row, 'Creado', 201);
    }

    public function show($id)
    {
        $row = $this->service->show($id);
        return ApiResponse::success($row, 'Detalle');
    }

    public function update(ClassScheduleUpdateRequest $request, $id)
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
