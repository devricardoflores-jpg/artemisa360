<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SucursalController;
use App\Http\Controllers\RolController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\PermisoController;

use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\MarcaController;
use App\Http\Controllers\UnidadMedidaController;

use App\Http\Controllers\ProductoController;

Route::get('/', function () {
    return view('welcome');
});



Route::middleware('auth')->group(function () {
     Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::resource('sucursales', SucursalController::class);

    Route::resource('roles', RolController::class);
        Route::get(
            'roles/{role}/permisos',
            [RolController::class, 'permisos']
        )->name('roles.permisos');

        Route::post(
            'roles/{role}/permisos',
            [RolController::class, 'guardarPermisos']
        )->name('roles.permisos.guardar');


    Route::resource('usuarios', UsuarioController::class);
    Route::resource('permisos', PermisoController::class);

    Route::resource('categorias', CategoriaController::class);
    Route::resource('marcas', MarcaController::class);
    Route::resource('unidades-medida', UnidadMedidaController::class);

    Route::resource('productos', ProductoController::class);
});

require __DIR__.'/auth.php';
