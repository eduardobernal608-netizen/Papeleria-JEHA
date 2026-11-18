<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ModuloController;
use App\Http\Controllers\TicketDetalleController;
use App\Http\Controllers\PermisoController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\RolController;
use App\Http\Controllers\ClienteController;


/*
|--------------------------------------------------------------------------
| LOGIN
|--------------------------------------------------------------------------
*/

Route::get(
    '/login',
    [
        LoginController::class,
        'formulario'
    ]
)->name('login');


Route::post(
    '/login',
    [
        LoginController::class,
        'ingresar'
    ]
)->name('login.ingresar');


/*
|--------------------------------------------------------------------------
| REGISTRO
|--------------------------------------------------------------------------
*/

Route::get(
    '/registro',
    [
        LoginController::class,
        'formularioRegistro'
    ]
)->name('registro');


Route::post(
    '/registro',
    [
        LoginController::class,
        'registrar'
    ]
)->name('registro.guardar');



Route::middleware(
    'sesion'
)->group(function () {


    /*
    |--------------------------------------------------------------------------
    | DASHBOARD
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/',
        [
            DashboardController::class,
            'index'
        ]
    )->name('dashboard');


    /*
    |--------------------------------------------------------------------------
    | CLIENTE
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/cliente',
        [
            ClienteController::class,
            'inicio'
        ]
    )->name(
        'cliente.inicio'
    );


    Route::get(
        '/cliente/productos',
        [
            ClienteController::class,
            'productos'
        ]
    )->name(
        'cliente.productos'
    );


    Route::get(
        '/cliente/productos/{id}',
        [
            ClienteController::class,
            'productoDetalle'
        ]
    )->name(
        'cliente.producto.detalle'
    );


    Route::get(
        '/cliente/servicios',
        [
            ClienteController::class,
            'servicios'
        ]
    )->name(
        'cliente.servicios'
    );


    /*
    |--------------------------------------------------------------------------
    | MÓDULOS
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/modulos/{modulo}',
        [
            ModuloController::class,
            'index'
        ]
    )
        ->middleware(
            'permiso:ver'
        )
        ->name(
            'modulos.index'
        );


    Route::post(
        '/modulos/{modulo}',
        [
            ModuloController::class,
            'store'
        ]
    )
        ->middleware(
            'permiso:crear'
        )
        ->name(
            'modulos.store'
        );


    Route::put(
        '/modulos/{modulo}/{id}',
        [
            ModuloController::class,
            'update'
        ]
    )
        ->middleware(
            'permiso:editar'
        )
        ->name(
            'modulos.update'
        );


    Route::delete(
        '/modulos/{modulo}/{id}',
        [
            ModuloController::class,
            'destroy'
        ]
    )
        ->middleware(
            'permiso:borrar'
        )
        ->name(
            'modulos.destroy'
        );


    /*
    |--------------------------------------------------------------------------
    | TICKETS
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/tickets/{id}',
        [
            TicketDetalleController::class,
            'show'
        ]
    )->name(
        'tickets.show'
    );


    Route::post(
        '/tickets/{id}/detalle',
        [
            TicketDetalleController::class,
            'add'
        ]
    )->name(
        'tickets.add'
    );


    Route::delete(
        '/tickets/{id}/detalle/{tipo}/{detalle}',
        [
            TicketDetalleController::class,
            'remove'
        ]
    )->name(
        'tickets.remove'
    );


    /*
    |--------------------------------------------------------------------------
    | REDIRECCIONES DE MÓDULOS
    |--------------------------------------------------------------------------
    */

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


    foreach (
        $modulos
        as $modulo
    ) {

        Route::get(
            '/' . $modulo,
            function () use ($modulo) {

                return redirect()
                    ->route(
                        'modulos.index',
                        [
                            'modulo' =>
                                $modulo
                        ]
                    );
            }
        );
    }


    /*
    |--------------------------------------------------------------------------
    | ROLES
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/roles',
        [
            RolController::class,
            'index'
        ]
    )->name(
        'roles.index'
    );


    Route::post(
        '/roles',
        [
            RolController::class,
            'store'
        ]
    )->name(
        'roles.store'
    );


    Route::put(
        '/roles/{id}',
        [
            RolController::class,
            'update'
        ]
    )->name(
        'roles.update'
    );


    Route::delete(
        '/roles/{id}',
        [
            RolController::class,
            'destroy'
        ]
    )->name(
        'roles.destroy'
    );


    /*
    |--------------------------------------------------------------------------
    | PERMISOS
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/permisos',
        [
            PermisoController::class,
            'index'
        ]
    )->name(
        'permisos.index'
    );


    Route::post(
        '/permisos',
        [
            PermisoController::class,
            'guardar'
        ]
    )->name(
        'permisos.guardar'
    );


    /*
    |--------------------------------------------------------------------------
    | USUARIOS
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/usuarios',
        [
            UsuarioController::class,
            'index'
        ]
    )->name(
        'usuarios.index'
    );


    Route::put(
        '/usuarios/{id}',
        [
            UsuarioController::class,
            'update'
        ]
    )->name(
        'usuarios.update'
    );


    /*
    |--------------------------------------------------------------------------
    | CERRAR SESIÓN
    |--------------------------------------------------------------------------
    */

    Route::post(
        '/logout',
        [
            LoginController::class,
            'salir'
        ]
    )->name(
        'logout'
    );
});