<?php
namespace App\Http\Controllers\Api\V1;

use App\Helpers\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\CountryStoreRequest;
use App\Http\Requests\Api\V1\CountryUpdateRequest;
use App\Services\Interfaces\CountryServiceInterface;
use Illuminate\Http\Request;

class CountryController extends Controller
{
    public function __construct(protected CountryServiceInterface $service)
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
        ], 'Listado de countries');
    }

    public function store(CountryStoreRequest $request)
    {
        $country = $this->service->store($request->validated());
        return ApiResponse::success($country, 'Creado', 201);
    }

    public function show($id)
    {
        $country = $this->service->show($id);
        return ApiResponse::success($country, 'Detalle');
    }

    public function update(CountryUpdateRequest $request, $id)
    {
        $country = $this->service->update($id, $request->validated());
        return ApiResponse::success($country, 'Actualizado');
    }

    public function destroy($id)
    {
        $this->service->delete($id);
        return ApiResponse::success(null, 'Eliminado', 204);
    }
}
