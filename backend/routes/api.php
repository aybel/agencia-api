<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BranchController;
use App\Http\Controllers\BrandController;
use App\Http\Controllers\CityController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\StateController;
use App\Http\Controllers\VehicleTypeController;
use App\Http\Controllers\SubBrandController;
use App\Http\Controllers\CarController;
use App\Http\Controllers\JobTitleController;
use App\Http\Controllers\PartController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
| Todas las rutas se sirven bajo el prefijo /api (ej. GET /api/ping).
*/

Route::prefix('v1')->group(function () {
    Route::get('/ping', fn() => response()->json(['status' => 'ok Acceso a la API correcto']));

    Route::prefix('auth')->group(function () {
        Route::post('login', [AuthController::class, 'login'])->middleware('throttle:login');
        // Fuera de auth:api a propósito: debe aceptar un token expirado dentro de la ventana de refresco.
        Route::post('refresh', [AuthController::class, 'refresh'])->middleware('throttle:30,1');

        Route::middleware('auth:api')->group(function () {
            Route::get('me', [AuthController::class, 'me']);
            // Rutas para regresar el menu
            // mediante el permiso del usuario
            Route::get('menu', [MenuController::class, 'getUserMenu']);
            Route::post('logout', [AuthController::class, 'logout']);

            // Rutas para administrar sucursales
            Route::prefix('branches')->group(function () {
                Route::get('/filter', [BranchController::class, 'filter'])->middleware('permission:branches.view_any');
                Route::post('/filter', [BranchController::class, 'filter'])->middleware('permission:branches.view_any');
                Route::post('/', [BranchController::class, 'store'])->middleware('permission:branches.create');
                Route::put('/{id}', [BranchController::class, 'update'])->middleware('permission:branches.update');
                Route::delete('/{id}', [BranchController::class, 'destroy'])->middleware('permission:branches.delete'); #no se usa
            });
            // Rutas para estado como es un catálogo fijo sólo tiene el método filter para llenar
            Route::prefix('states')->group(function () {
                Route::get('/filter', [StateController::class, 'filter']);
            });
            // Municipios: catálogo fijo, solo consulta.
            Route::prefix('cities')->group(function () {
                Route::get('/filter', [CityController::class, 'filter']);
            });
            // Rutas para clientes
            Route::prefix('customers')->group(function () {
                Route::get('/filter', [CustomerController::class, 'filter'])->middleware('permission:customers.view_any');
                Route::post('/filter', [CustomerController::class, 'filter'])->middleware('permission:customers.view_any');
                Route::post('/', [CustomerController::class, 'store'])->middleware('permission:customers.create');
                Route::put('/{id}', [CustomerController::class, 'update'])->middleware('permission:customers.update');
                Route::delete('/{id}', [CustomerController::class, 'destroy'])->middleware('permission:customers.delete');
            });
            // Rutas para tipos de vehiculos
            Route::prefix('vehicle_types')->group(function () {
                Route::get('/filter', [VehicleTypeController::class, 'filter'])->middleware('permission:vehicle_types.view_any');
                Route::post('/filter', [VehicleTypeController::class, 'filter'])->middleware('permission:vehicle_types.view_any');
                Route::post('/', [VehicleTypeController::class, 'store'])->middleware('permission:vehicle_types.create');
                Route::put('/{id}', [VehicleTypeController::class, 'update'])->middleware('permission:vehicle_types.update');
            });
            // Rutas para puestos de los empleados. Se dan de baja con is_active: no hay ruta DELETE.
            Route::prefix('job_titles')->group(function () {
                Route::get('/filter', [JobTitleController::class, 'filter'])->middleware('permission:job_titles.view_any');
                Route::post('/filter', [JobTitleController::class, 'filter'])->middleware('permission:job_titles.view_any');
                Route::post('/', [JobTitleController::class, 'store'])->middleware('permission:job_titles.create');
                Route::put('/{id}', [JobTitleController::class, 'update'])->middleware('permission:job_titles.update');
            });
            // Rutas para refacciones. El borrado es lógico (deleted_at).
            Route::prefix('parts')->group(function () {
                Route::get('/filter', [PartController::class, 'filter'])->middleware('permission:parts.view_any');
                Route::post('/filter', [PartController::class, 'filter'])->middleware('permission:parts.view_any');
                Route::post('/', [PartController::class, 'store'])->middleware('permission:parts.create');
                Route::put('/{id}', [PartController::class, 'update'])->middleware('permission:parts.update');
                Route::delete('/{id}', [PartController::class, 'destroy'])->middleware('permission:parts.delete');
            });
            // Rutas para marcas
            Route::prefix('brands')->group(function () {
                Route::get('/filter', [BrandController::class, 'filter'])->middleware('permission:brands.view_any');
                Route::post('/filter', [BrandController::class, 'filter'])->middleware('permission:brands.view_any');
                Route::post('/', [BrandController::class, 'store'])->middleware('permission:brands.create');
                Route::put('/{id}', [BrandController::class, 'update'])->middleware('permission:brands.update');
            });
            Route::prefix('sub_brands')->group(function () {
                Route::get('/filter', [SubBrandController::class, 'filter'])->middleware('permission:sub_brands.view_any');
                Route::post('/filter', [SubBrandController::class, 'filter'])->middleware('permission:sub_brands.view_any');
                Route::post('/', [SubBrandController::class, 'store'])->middleware('permission:sub_brands.create');
                Route::put('/{id}', [SubBrandController::class, 'update'])->middleware('permission:sub_brands.update');
            });
            //Rutas para la tablas de carros
            Route::prefix('cars')->group(function () {
                Route::get('/filter', [CarController::class, 'filter'])->middleware('permission:cars.view_any');
                Route::post('/filter', [CarController::class, 'filter'])->middleware('permission:cars.view_any');
                Route::post('/', [CarController::class, 'store'])->middleware('permission:cars.create');
                Route::put('/{id}', [CarController::class, 'update'])->middleware('permission:cars.update');
                Route::delete('/{id}', [CarController::class, 'destroy'])->middleware('permission:cars.delete');
            });
        });
    });
});
