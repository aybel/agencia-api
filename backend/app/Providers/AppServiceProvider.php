<?php

namespace App\Providers;

use App\Repositories\Branch\BranchRepository;
use App\Repositories\Branch\BranchRepositoryInterface;
use App\Repositories\Brand\BrandRepository;
use App\Repositories\Brand\BrandRepositoryInterface;
use App\Repositories\Car\CarRepository;
use App\Repositories\Car\CarRepositoryInterface;
use App\Repositories\City\CityRepository;
use App\Repositories\City\CityRepositoryInterface;
use App\Repositories\Customer\CustomerRepository;
use App\Repositories\Customer\CustomerRepositoryInterface;
use App\Repositories\JobTitle\JobTitleRepository;
use App\Repositories\JobTitle\JobTitleRepositoryInterface;
use App\Repositories\Part\PartRepository;
use App\Repositories\Part\PartRepositoryInterface;
use App\Repositories\Menu\MenuItemRepository;
use App\Repositories\Menu\MenuItemRepositoryInterface;
use App\Repositories\State\StateRepository;
use App\Repositories\State\StateRepositoryInterface;
use App\Repositories\SubBrand\SubBrandRepository;
use App\Repositories\SubBrand\SubBrandRepositoryInterface;
use App\Repositories\VehicleType\VehicleTypeRepository;
use App\Repositories\VehicleType\VehicleTypeRepositoryInterface;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Interface => implementación de cada repository.
     *
     * @var array<class-string, class-string>
     */
    public array $bindings = [
        MenuItemRepositoryInterface::class => MenuItemRepository::class,
        BranchRepositoryInterface::class => BranchRepository::class,
        StateRepositoryInterface::class => StateRepository::class,
        CityRepositoryInterface::class => CityRepository::class,
        CustomerRepositoryInterface::class => CustomerRepository::class,
        VehicleTypeRepositoryInterface::class=>VehicleTypeRepository::class,
        BrandRepositoryInterface::class=>BrandRepository::class,
        SubBrandRepositoryInterface::class => SubBrandRepository::class,
        CarRepositoryInterface::class=>CarRepository::class,
        JobTitleRepositoryInterface::class => JobTitleRepository::class,
        PartRepositoryInterface::class => PartRepository::class,
    ];

    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // 5 intentos de login por minuto por combinación de email e IP (frena fuerza bruta).
        RateLimiter::for('login', function (Request $request) {
            return Limit::perMinute(5)->by(strtolower((string) $request->input('email')).'|'.$request->ip());
        });
    }
}
