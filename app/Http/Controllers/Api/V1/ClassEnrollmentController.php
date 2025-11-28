<?php
namespace App\Http\Controllers\Api\V1;

use App\Helpers\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\ClassEnrollmentStoreRequest;
use App\Http\Requests\Api\V1\ClassEnrollmentUpdateRequest;
use App\Services\Interfaces\ClassEnrollmentServiceInterface;
use Illuminate\Http\Request;

class ClassEnrollmentController extends Controller
{
    public function __construct(protected ClassEnrollmentServiceInterface $service)
    {
        $this->middleware('auth:sanctum');
    }

    public function index(Request $request)
    {
        $perPage = (int) $request->get('per_page', 15);
        $filters = $request->only(['customer_id','class_schedule_id','date_from','date_to']);
        $items = $this->service->paginate($perPage, $filters);
        return ApiResponse::success($items, 'Listado paginado inscripciones');
    }

    public function store(ClassEnrollmentStoreRequest $request)
    {
        $row = $this->service->store($request->validated());
        return ApiResponse::success($row, 'Inscripción creada', 201);
    }

    public function show($id)
    {
        $row = $this->service->show($id);
        return ApiResponse::success($row, 'Detalle inscripción');
    }

    public function update(ClassEnrollmentUpdateRequest $request, $id)
    {
        $row = $this->service->update($id, $request->validated());
        return ApiResponse::success($row, 'Inscripción actualizada');
    }

    public function destroy($id)
    {
        $this->service->delete($id);
        return ApiResponse::success(null, 'Inscripción eliminada', 204);
    }
}
