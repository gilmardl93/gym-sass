<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\CountryController;
use App\Http\Controllers\Api\V1\StateController;
use App\Http\Controllers\Api\V1\ProvinceController;
use App\Http\Controllers\Api\V1\DistrictController;

Route::group(['prefix' => 'v1', 'middleware' => ['api','auth:sanctum']], function () {
    Route::apiResource('countries', CountryController::class);
    Route::apiResource('states', StateController::class);
    Route::apiResource('provinces', ProvinceController::class);
    Route::apiResource('districts', DistrictController::class);
    // Users module routes
    Route::get('users/list-by-status', [UserController::class, 'listByStatus'])->name('users.list-by-status');
    Route::apiResource('users', UserController::class);
    // Customers module routes
    Route::get('customers/list-by-status', [CustomerController::class, 'listByStatus'])->name('customers.list-by-status');
    Route::apiResource('customers', CustomerController::class);
    // Memberships module routes
    Route::get('memberships/list-by-status', [MembershipController::class, 'listByStatus'])->name('memberships.list-by-status');
    Route::apiResource('memberships', MembershipController::class);
    // Classes module
    Route::apiResource('class-types', ClassTypeController::class);
    Route::apiResource('classes', ClassController::class);
    Route::apiResource('class-schedules', ClassScheduleController::class);
    // Products module
    Route::get('products/list-by-status', [ProductController::class, 'listByStatus'])->name('products.list-by-status');
    Route::apiResource('products', ProductController::class);
    // Services module
    Route::get('services/list-by-status', [GymServiceController::class, 'listByStatus'])->name('services.list-by-status');
    Route::apiResource('services', GymServiceController::class);
    // Sales module
    Route::apiResource('sales', SaleController::class);
    Route::apiResource('sale-items', SaleItemController::class);
    // Customer memberships (assignments)
    Route::get('customer-memberships/list-by-status', [CustomerMembershipController::class, 'listByStatus'])->name('customer-memberships.list-by-status');
    Route::apiResource('customer-memberships', CustomerMembershipController::class);
    // Class enrollments
    Route::apiResource('class-enrollments', ClassEnrollmentController::class);
    // Payments
    Route::apiResource('payments', PaymentController::class);
});
