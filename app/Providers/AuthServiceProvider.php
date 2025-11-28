<?php
namespace App\Providers;

use App\Models\Country;
use App\Models\State;
use App\Models\Province;
use App\Models\District;
use App\Policies\CountryPolicy;
use App\Policies\StatePolicy;
use App\Policies\ProvincePolicy;
use App\Policies\DistrictPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        Country::class => CountryPolicy::class,
        State::class => StatePolicy::class,
        Province::class => ProvincePolicy::class,
        District::class => DistrictPolicy::class,
    ];

    public function boot()
    {
        $this->registerPolicies();
    }
}
