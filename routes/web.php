<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ModuloController;
use App\Http\Controllers\TicketDetalleController;
use App\Http\Controllers\PermisoController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\UsuarioController;

Route::get('/login', [LoginController::class, 'formulario'])
    ->name('login');

Route::post('/login', [LoginController::class, 'ingresar'])
    ->name('login.ingresar');


Route::middleware('sesion')->group(function () {

    Route::get('/', [DashboardController::class, 'index'])
        ->name('dashboard');


    Route::get('/modulos/{modulo}', [ModuloController::class, 'index'])
        ->middleware('permiso:ver')
        ->name('modulos.index');

    Route::post('/modulos/{modulo}', [ModuloController::class, 'store'])
        ->middleware('permiso:crear')
        ->name('modulos.store');

    Route::put('/modulos/{modulo}/{id}', [ModuloController::class, 'update'])
        ->middleware('permiso:editar')
        ->name('modulos.update');

    Route::delete('/modulos/{modulo}/{id}', [ModuloController::class, 'destroy'])
        ->middleware('permiso:borrar')
        ->name('modulos.destroy');


    Route::get('/tickets/{id}', [TicketDetalleController::class, 'show'])
        ->name('tickets.show');

    Route::post('/tickets/{id}/detalle', [TicketDetalleController::class, 'add'])
        ->name('tickets.add');

    Route::delete(
        '/tickets/{id}/detalle/{tipo}/{detalle}',
        [TicketDetalleController::class, 'remove']
    )->name('tickets.remove');


    $modulos = [
        'productos',
        'marcas',
        'categorias',
        'empleados',
        'entradas',
        'servicios',
        'tipo_servicios',
        'ticket',
        'venta_productos',
        'venta_servicios'
    ];

    foreach ($modulos as $modulo) {

        Route::get('/' . $modulo, function () use ($modulo) {

            return redirect()->route('modulos.index', [
                'modulo' => $modulo
            ]);

        });

    }


    Route::get('/permisos', [PermisoController::class, 'index'])
        ->name('permisos.index');

    Route::post('/permisos', [PermisoController::class, 'guardar'])
        ->name('permisos.guardar');


    Route::get('/usuarios', [UsuarioController::class, 'index'])
        ->name('usuarios.index');

    Route::post('/usuarios', [UsuarioController::class, 'store'])
        ->name('usuarios.store');

    Route::get('/usuarios/{id}/editar', [UsuarioController::class, 'edit'])
        ->name('usuarios.edit');

    Route::put('/usuarios/{id}', [UsuarioController::class, 'update'])
        ->name('usuarios.update');

    Route::delete('/usuarios/{id}', [UsuarioController::class, 'destroy'])
        ->name('usuarios.destroy');


    Route::post('/logout', [LoginController::class, 'salir'])
        ->name('logout');

});