<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Repositories\Interfaces\CountryRepositoryInterface;
use App\Repositories\Implementations\EloquentCountryRepository;
use App\Repositories\Interfaces\StateRepositoryInterface;
use App\Repositories\Implementations\EloquentStateRepository;
use App\Repositories\Interfaces\ProvinceRepositoryInterface;
use App\Repositories\Implementations\EloquentProvinceRepository;
use App\Repositories\Interfaces\DistrictRepositoryInterface;
use App\Repositories\Implementations\EloquentDistrictRepository;
use App\Repositories\Interfaces\UserRepositoryInterface;
use App\Repositories\Implementations\EloquentUserRepository;
use App\Repositories\Interfaces\CustomerRepositoryInterface;
use App\Repositories\Implementations\EloquentCustomerRepository;
use App\Repositories\Interfaces\MembershipRepositoryInterface;
use App\Repositories\Implementations\EloquentMembershipRepository;
use App\Repositories\Interfaces\ClassTypeRepositoryInterface;
use App\Repositories\Implementations\EloquentClassTypeRepository;
use App\Repositories\Interfaces\ClassRepositoryInterface;
use App\Repositories\Implementations\EloquentClassRepository;
use App\Repositories\Interfaces\ClassScheduleRepositoryInterface;
use App\Repositories\Implementations\EloquentClassScheduleRepository;
use App\Repositories\Interfaces\ProductRepositoryInterface;
use App\Repositories\Implementations\EloquentProductRepository;
use App\Repositories\Interfaces\GymServiceRepositoryInterface;
use App\Repositories\Implementations\EloquentGymServiceRepository;
use App\Repositories\Interfaces\SaleRepositoryInterface;
use App\Repositories\Implementations\EloquentSaleRepository;
use App\Repositories\Interfaces\SaleItemRepositoryInterface;
use App\Repositories\Implementations\EloquentSaleItemRepository;
use App\Repositories\Interfaces\CustomerMembershipRepositoryInterface;
use App\Repositories\Implementations\EloquentCustomerMembershipRepository;
use App\Repositories\Interfaces\ClassEnrollmentRepositoryInterface;
use App\Repositories\Implementations\EloquentClassEnrollmentRepository;
use App\Repositories\Interfaces\PaymentRepositoryInterface;
use App\Repositories\Implementations\EloquentPaymentRepository;

use App\Services\Interfaces\CountryServiceInterface;
use App\Services\Implementations\CountryService;
use App\Services\Interfaces\StateServiceInterface;
use App\Services\Implementations\StateService;
use App\Services\Interfaces\ProvinceServiceInterface;
use App\Services\Implementations\ProvinceService;
use App\Services\Interfaces\DistrictServiceInterface;
use App\Services\Implementations\DistrictService;
use App\Services\Interfaces\UserServiceInterface;
use App\Services\Implementations\UserService;
use App\Services\Interfaces\CustomerServiceInterface;
use App\Services\Implementations\CustomerService;
use App\Services\Interfaces\MembershipServiceInterface;
use App\Services\Implementations\MembershipService;
use App\Services\Interfaces\ClassTypeServiceInterface;
use App\Services\Implementations\ClassTypeService;
use App\Services\Interfaces\ClassServiceInterface;
use App\Services\Implementations\ClassService;
use App\Services\Interfaces\ClassScheduleServiceInterface;
use App\Services\Implementations\ClassScheduleService;
use App\Services\Interfaces\ProductServiceInterface;
use App\Services\Implementations\ProductService;
use App\Services\Interfaces\GymServiceServiceInterface;
use App\Services\Implementations\GymServiceService;
use App\Services\Interfaces\SaleServiceInterface;
use App\Services\Implementations\SaleService;
use App\Services\Interfaces\SaleItemServiceInterface;
use App\Services\Implementations\SaleItemService;
use App\Services\Interfaces\CustomerMembershipServiceInterface;
use App\Services\Implementations\CustomerMembershipService;
use App\Services\Interfaces\ClassEnrollmentServiceInterface;
use App\Services\Implementations\ClassEnrollmentService;
use App\Services\Interfaces\PaymentServiceInterface;
use App\Services\Implementations\PaymentService;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Bind repositories
        $this->app->bind(CountryRepositoryInterface::class, EloquentCountryRepository::class);
        $this->app->bind(StateRepositoryInterface::class, EloquentStateRepository::class);
        $this->app->bind(ProvinceRepositoryInterface::class, EloquentProvinceRepository::class);
        $this->app->bind(DistrictRepositoryInterface::class, EloquentDistrictRepository::class);
        $this->app->bind(UserRepositoryInterface::class, EloquentUserRepository::class);
        $this->app->bind(CustomerRepositoryInterface::class, EloquentCustomerRepository::class);
        $this->app->bind(MembershipRepositoryInterface::class, EloquentMembershipRepository::class);
        $this->app->bind(ClassTypeRepositoryInterface::class, EloquentClassTypeRepository::class);
        $this->app->bind(ClassRepositoryInterface::class, EloquentClassRepository::class);
        $this->app->bind(ClassScheduleRepositoryInterface::class, EloquentClassScheduleRepository::class);
        $this->app->bind(ProductRepositoryInterface::class, EloquentProductRepository::class);
        $this->app->bind(GymServiceRepositoryInterface::class, EloquentGymServiceRepository::class);
        $this->app->bind(SaleRepositoryInterface::class, EloquentSaleRepository::class);
        $this->app->bind(SaleItemRepositoryInterface::class, EloquentSaleItemRepository::class);
        $this->app->bind(CustomerMembershipRepositoryInterface::class, EloquentCustomerMembershipRepository::class);
        $this->app->bind(ClassEnrollmentRepositoryInterface::class, EloquentClassEnrollmentRepository::class);
        $this->app->bind(PaymentRepositoryInterface::class, EloquentPaymentRepository::class);

        // Bind services
        $this->app->bind(CountryServiceInterface::class, CountryService::class);
        $this->app->bind(StateServiceInterface::class, StateService::class);
        $this->app->bind(ProvinceServiceInterface::class, ProvinceService::class);
        $this->app->bind(DistrictServiceInterface::class, DistrictService::class);
        $this->app->bind(UserServiceInterface::class, UserService::class);
        $this->app->bind(CustomerServiceInterface::class, CustomerService::class);
        $this->app->bind(MembershipServiceInterface::class, MembershipService::class);
        $this->app->bind(ClassTypeServiceInterface::class, ClassTypeService::class);
        $this->app->bind(ClassServiceInterface::class, ClassService::class);
        $this->app->bind(ClassScheduleServiceInterface::class, ClassScheduleService::class);
        $this->app->bind(ProductServiceInterface::class, ProductService::class);
        $this->app->bind(GymServiceServiceInterface::class, GymServiceService::class);
        $this->app->bind(SaleServiceInterface::class, SaleService::class);
        $this->app->bind(SaleItemServiceInterface::class, SaleItemService::class);
        $this->app->bind(CustomerMembershipServiceInterface::class, CustomerMembershipService::class);
        $this->app->bind(ClassEnrollmentServiceInterface::class, ClassEnrollmentService::class);
        $this->app->bind(PaymentServiceInterface::class, PaymentService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
