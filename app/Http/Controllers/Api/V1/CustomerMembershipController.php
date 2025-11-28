<?php
namespace App\Http\Controllers\Api\V1;

use App\Helpers\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\CustomerMembershipStoreRequest;
use App\Http\Requests\Api\V1\CustomerMembershipUpdateRequest;
use App\Services\Interfaces\CustomerMembershipServiceInterface;
use Illuminate\Http\Request;

class CustomerMembershipController extends Controller
{
    public function __construct(protected CustomerMembershipServiceInterface $service)
    {
        $this->middleware('auth:sanctum');
    }

    public function index(Request $request)
    {
        $perPage = (int) $request->get('per_page', 15);
        $filters = $request->only(['customer_id','membership_id','status','date_from','date_to']);
        $items = $this->service->paginate($perPage, $filters);
        return ApiResponse::success($items, 'Listado paginado customer memberships');
    }

    public function store(CustomerMembershipStoreRequest $request)
    {
        $row = $this->service->store($request->validated());
        return ApiResponse::success($row, 'Asignación creada', 201);
    }

    public function show($id)
    {
        $row = $this->service->show($id);
        return ApiResponse::success($row, 'Detalle asignación');
    }

    public function update(CustomerMembershipUpdateRequest $request, $id)
    {
        $row = $this->service->update($id, $request->validated());
        return ApiResponse::success($row, 'Asignación actualizada');
    }

    public function destroy($id)
    {
        $this->service->delete($id);
        return ApiResponse::success(null, 'Asignación eliminada', 204);
    }

    public function listByStatus(Request $request)
    {
        $status = $request->get('status');
        if (!$status) {
            return ApiResponse::error('status parameter required', 400);
        }
        $items = $this->service->listByStatus($status);
        return ApiResponse::success($items, 'Listado por status');
    }
}
