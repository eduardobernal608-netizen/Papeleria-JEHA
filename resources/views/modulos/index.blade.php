@extends('layouts.app')

@section('content')

@php
    $titulos = [
        'productos' => 'Productos',
        'marcas' => 'Marcas',
        'categorias' => 'Categorías',
        'empleados' => 'Empleados',
        'entradas' => 'Entradas',
        'servicios' => 'Servicios',
        'tipo_servicios' => 'Tipos de servicios',
        'ticket' => 'Tickets',
        'venta_productos' => 'Venta de productos',
        'venta_servicios' => 'Venta de servicios'
    ];

    $labels = [
        'nombre_producto' => 'Nombre del producto',
        'precio_venta' => 'Precio de venta',
        'precio_entrada' => 'Precio de entrada',
        'id_marca' => 'Marca',
        'id_categoria' => 'Categoría',
        'id_tipo' => 'Tipo de servicio',
        'id_producto' => 'Producto',
        'id_servicio' => 'Servicio',
        'id_ticket' => 'Ticket',
        'id_empleado' => 'Empleado',
        'apellido_paterno' => 'Apellido paterno',
        'apellido_materno' => 'Apellido materno',
        'cantidad' => 'Cantidad',
        'fecha' => 'Fecha',
        'precio' => 'Precio',
        'nombre' => 'Nombre',
        'total' => 'Total'
    ];

    $esTicket = $modulo === 'ticket';
    $esProductos = $modulo === 'productos';

    $permisosUsuario = session(
        'permisos_usuario',
        []
    );

    $esAdministrador =
        (int) session('id_rol') === 1;

    $puedeCrear =
        $esAdministrador ||
        in_array(
            $modulo . '.crear',
            $permisosUsuario
        );

    $puedeEditar =
        $esAdministrador ||
        in_array(
            $modulo . '.editar',
            $permisosUsuario
        );

    $puedeBorrar =
        $esAdministrador ||
        in_array(
            $modulo . '.borrar',
            $permisosUsuario
        );

    $mostrarAcciones =
        $esTicket ||
        $puedeEditar ||
        $puedeBorrar;

    $empleadoSesion = null;

    if (session('id_empleado')) {
        $empleadoSesion =
            collect(
                $options['id_empleado'] ?? []
            )
            ->firstWhere(
                'id',
                session('id_empleado')
            );
    }
@endphp


<div class="d-flex justify-content-between align-items-center mb-4">

    <div>

        <h1 class="page-title">
            {{ $titulos[$modulo] ?? ucfirst($modulo) }}
        </h1>

        <p class="text-secondary mb-0">

            {{ $esTicket
                ? 'Registra las ventas realizadas en la papelería.'
                : 'Consulta y administra tus registros.' }}

        </p>

    </div>


    @if($puedeCrear)

        @if($esTicket)

            <div class="d-flex gap-2">

                <button
                    type="button"
                    class="btn btn-gold"
                    data-bs-toggle="modal"
                    data-bs-target="#ventaProductos"
                >

                    <i class="bi bi-cart3 me-1"></i>

                    Venta de productos

                </button>


                <button
                    type="button"
                    class="btn btn-primary"
                    data-bs-toggle="modal"
                    data-bs-target="#ventaServicios"
                >

                    <i class="bi bi-tools me-1"></i>

                    Venta de servicios

                </button>

            </div>

        @else

            <button
                type="button"
                class="btn btn-gold"
                data-bs-toggle="modal"
                data-bs-target="#nuevo"
            >

                <i class="bi bi-plus-lg"></i>

                Nuevo registro

            </button>

        @endif

    @endif

</div>


@if(session('ok'))

    <div class="alert alert-success alert-dismissible fade show">

        <i class="bi bi-check-circle me-2"></i>

        {{ session('ok') }}

        <button
            type="button"
            class="btn-close"
            data-bs-dismiss="alert"
        ></button>

    </div>

@endif


@if(session('error'))

    <div class="alert alert-danger alert-dismissible fade show">

        <i class="bi bi-exclamation-circle me-2"></i>

        {{ session('error') }}

        <button
            type="button"
            class="btn-close"
            data-bs-dismiss="alert"
        ></button>

    </div>

@endif


@if($errors->any())

    <div class="alert alert-danger">

        <strong>
            Revisa los siguientes datos:
        </strong>

        <ul class="mb-0">

            @foreach($errors->all() as $error)

                <li>
                    {{ $error }}
                </li>

            @endforeach

        </ul>

    </div>

@endif



<div class="card p-3 p-md-4">

    <form
        id="formBusqueda"
        class="row g-2 mb-3"
        method="GET"
        autocomplete="off"
    >

        <div class="col-md-6">

            <div class="input-group">

                <span class="input-group-text">

                    <i class="bi bi-search"></i>

                </span>

                <input
                    type="text"
                    id="buscarAutomatico"
                    class="form-control"
                    name="buscar"
                    value="{{ $buscar }}"
                    placeholder="Escribe para buscar..."
                    autocomplete="off"
                >

                <button
                    type="button"
                    id="limpiarBusqueda"
                    class="btn btn-outline-secondary"
                    title="Limpiar búsqueda"
                >

                    <i class="bi bi-x-lg"></i>

                </button>

            </div>

        </div>


        <div class="col-auto">

            <div
                id="estadoBusqueda"
                class="text-secondary small mt-2 d-none"
            >

                <span
                    class="spinner-border spinner-border-sm me-1"
                ></span>

                Buscando...

            </div>

        </div>

    </form>



    <div id="contenedorRegistros">

        <div class="table-responsive">

            <table class="table table-hover align-middle">

                <thead>

                    <tr>

                        @foreach(
                            $config['fields']
                            as $field
                        )

                            <th>
                                {{ $labels[$field] ?? $field }}
                            </th>

                        @endforeach


                        @if($esProductos)

                            <th>
                                Disponibles
                            </th>

                        @endif


                        @if($mostrarAcciones)

                            <th>
                                Acciones
                            </th>

                        @endif

                    </tr>

                </thead>


                <tbody>

                    @forelse(
                        $registros
                        as $registro
                    )

                        <tr>

                            @foreach(
                                $config['fields']
                                as $field
                            )

                                <td>

                                    @if(
                                        isset(
                                            $config['fks'][$field]
                                        )
                                    )

                                        @php

                                            $item =
                                                collect(
                                                    $options[$field] ?? []
                                                )
                                                ->firstWhere(
                                                    'id',
                                                    $registro->{$field}
                                                );

                                        @endphp


                                        {{ $item['nombre']
                                            ?? $registro->{$field} }}


                                    @elseif(
                                        in_array(
                                            $field,
                                            [
                                                'precio',
                                                'precio_venta',
                                                'precio_entrada',
                                                'total'
                                            ]
                                        )
                                    )

                                        ${{ number_format(
                                            (float) $registro->{$field},
                                            2
                                        ) }}

                                    @else

                                        {{ $registro->{$field} }}

                                    @endif

                                </td>

                            @endforeach


                            @if($esProductos)

                                @php

                                    $disponibles =
                                        (int)
                                        ($registro->disponibles ?? 0);

                                @endphp

                                <td>

                                    <span
                                        class="badge {{ $disponibles > 0 ? 'bg-success' : 'bg-danger' }}"
                                    >

                                        {{ $disponibles }}

                                    </span>

                                </td>

                            @endif


                            @if($mostrarAcciones)

                                <td class="text-nowrap">


                                    @if($esTicket)

                                        <a
                                            class="btn btn-sm btn-outline-primary"
                                            href="{{ route(
                                                'tickets.show',
                                                $registro->{$config['pk']}
                                            ) }}"
                                        >

                                            <i class="bi bi-eye"></i>

                                            Detalle

                                        </a>

                                    @endif


                                    @if($puedeEditar)

                                        <button
                                            type="button"
                                            class="btn btn-sm btn-outline-secondary"
                                            data-bs-toggle="modal"
                                            data-bs-target="#edit{{ $registro->{$config['pk']} }}"
                                        >

                                            <i class="bi bi-pencil-square"></i>

                                            Editar

                                        </button>

                                    @endif


                                    @if($puedeBorrar)

                                        <button
                                            type="button"
                                            class="btn btn-sm btn-outline-danger btn-eliminar"
                                            data-url="{{ route(
                                                'modulos.destroy',
                                                [
                                                    $modulo,
                                                    $registro->{$config['pk']}
                                                ]
                                            ) }}"
                                            data-bs-toggle="modal"
                                            data-bs-target="#modalEliminar"
                                        >

                                            <i class="bi bi-trash3"></i>

                                            Eliminar

                                        </button>

                                    @endif

                                </td>

                            @endif

                        </tr>


                    @empty

                        @php

                            $columnasExtra = 0;

                            if ($esProductos) {
                                $columnasExtra++;
                            }

                            if ($mostrarAcciones) {
                                $columnasExtra++;
                            }

                        @endphp


                        <tr>

                            <td
                                colspan="{{ count($config['fields']) + $columnasExtra }}"
                                class="text-center py-5 text-secondary"
                            >

                                <i
                                    class="bi bi-search fs-3 d-block mb-2"
                                ></i>

                                No se encontraron registros.

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


        <div id="paginacionRegistros">

            {{ $registros->links(
                'pagination::bootstrap-5'
            ) }}

        </div>

    </div>

</div>



@if($puedeEditar)

    @foreach(
        $registros
        as $registro
    )

        <div
            class="modal fade"
            id="edit{{ $registro->{$config['pk']} }}"
            tabindex="-1"
            aria-hidden="true"
        >

            <div class="modal-dialog">

                <form
                    method="POST"
                    action="{{ route(
                        'modulos.update',
                        [
                            $modulo,
                            $registro->{$config['pk']}
                        ]
                    ) }}"
                    class="modal-content"
                >

                    @csrf
                    @method('PUT')


                    <div class="modal-header">

                        <h5 class="modal-title">

                            <i class="bi bi-pencil-square me-2"></i>

                            Editar registro

                        </h5>


                        <button
                            type="button"
                            class="btn-close"
                            data-bs-dismiss="modal"
                        ></button>

                    </div>


                    <div class="modal-body">

                        @include(
                            'modulos.fields',
                            [
                                'registro' => $registro
                            ]
                        )

                    </div>


                    <div class="modal-footer">

                        <button
                            type="button"
                            class="btn btn-outline-secondary"
                            data-bs-dismiss="modal"
                        >

                            Cancelar

                        </button>


                        <button
                            type="submit"
                            class="btn btn-primary"
                        >

                            <i class="bi bi-check-lg"></i>

                            Guardar cambios

                        </button>

                    </div>

                </form>

            </div>

        </div>

    @endforeach

@endif



@if($puedeBorrar)

<div
    class="modal fade"
    id="modalEliminar"
    tabindex="-1"
    aria-hidden="true"
>

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content">

            <div class="modal-header">

                <h5 class="modal-title">

                    <i
                        class="bi bi-exclamation-triangle text-danger me-2"
                    ></i>

                    Confirmar eliminación

                </h5>


                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal"
                ></button>

            </div>


            <div class="modal-body">

                <p class="mb-0">

                    ¿Seguro que deseas eliminar este registro?

                </p>

                <small class="text-secondary">

                    Esta acción no se puede deshacer.

                </small>

            </div>


            <div class="modal-footer">

                <button
                    type="button"
                    class="btn btn-outline-secondary"
                    data-bs-dismiss="modal"
                >

                    Cancelar

                </button>


                <form
                    id="formEliminar"
                    method="POST"
                >

                    @csrf
                    @method('DELETE')


                    <button
                        type="submit"
                        class="btn btn-danger"
                    >

                        <i class="bi bi-trash3 me-1"></i>

                        Eliminar

                    </button>

                </form>

            </div>

        </div>

    </div>

</div>

@endif



@if(
    $puedeCrear &&
    !$esTicket
)

<div
    class="modal fade"
    id="nuevo"
    tabindex="-1"
    aria-hidden="true"
>

    <div class="modal-dialog">

        <form
            class="modal-content"
            method="POST"
            action="{{ route(
                'modulos.store',
                $modulo
            ) }}"
        >

            @csrf


            <div class="modal-header">

                <h5 class="modal-title">

                    <i class="bi bi-plus-circle me-2"></i>

                    Nuevo registro

                </h5>


                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal"
                ></button>

            </div>


            <div class="modal-body">

                @include(
                    'modulos.fields',
                    [
                        'registro' => null
                    ]
                )

            </div>


            <div class="modal-footer">

                <button
                    type="button"
                    class="btn btn-outline-secondary"
                    data-bs-dismiss="modal"
                >

                    Cancelar

                </button>


                <button
                    type="submit"
                    class="btn btn-primary"
                >

                    <i class="bi bi-check-lg"></i>

                    Guardar registro

                </button>

            </div>

        </form>

    </div>

</div>

@endif



@if(
    $esTicket &&
    $puedeCrear
)

<div
    class="modal fade"
    id="ventaProductos"
    tabindex="-1"
    aria-hidden="true"
>

    <div class="modal-dialog modal-xl">

        <form
            id="formVentaProductos"
            class="modal-content"
            method="POST"
            action="{{ route(
                'modulos.store',
                'ticket'
            ) }}"
        >

            @csrf


            <div class="modal-header">

                <h5 class="modal-title">

                    <i class="bi bi-cart3 me-2"></i>

                    Venta de productos

                </h5>


                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal"
                ></button>

            </div>


            <div class="modal-body">

                <div class="row g-3 mb-4">

                    <div class="col-md-6">

                        <label class="form-label">
                            Fecha
                        </label>

                        <input
                            type="date"
                            name="fecha"
                            class="form-control"
                            value="{{ date('Y-m-d') }}"
                            required
                        >

                    </div>


                    <div class="col-md-6">

                        <label class="form-label">
                            Empleado
                        </label>


                        @if(
                            (int) session('id_rol') === 2 &&
                            session('id_empleado')
                        )

                            <input
                                type="hidden"
                                name="id_empleado"
                                value="{{ session('id_empleado') }}"
                            >


                            <input
                                type="text"
                                class="form-control"
                                value="{{ $empleadoSesion['nombre'] ?? session('nombre_usuario') }}"
                                readonly
                            >


                            <small class="text-secondary">

                                La venta se registrará con tu usuario.

                            </small>

                        @else

                            <select
                                name="id_empleado"
                                class="form-select"
                                required
                            >

                                <option value="">

                                    Selecciona un empleado

                                </option>


                                @foreach(
                                    $options['id_empleado'] ?? []
                                    as $empleado
                                )

                                    <option
                                        value="{{ $empleado['id'] }}"
                                    >

                                        {{ $empleado['nombre'] }}

                                    </option>

                                @endforeach

                            </select>

                        @endif

                    </div>

                </div>


                <div class="border rounded p-3 mb-4">

                    <h5 class="mb-3">

                        <i class="bi bi-bag me-2"></i>

                        Productos

                    </h5>


                    <div class="row g-2 mb-2 d-none d-md-flex">

                        <div class="col-md-6">

                            <small class="text-secondary">
                                Producto
                            </small>

                        </div>


                        <div class="col-md-2">

                            <small class="text-secondary">
                                Cantidad
                            </small>

                        </div>


                        <div class="col-md-3">

                            <small class="text-secondary">
                                Subtotal
                            </small>

                        </div>

                    </div>


                    <div id="productosVenta">

                        <div class="row g-2 mb-3 producto-fila">

                            <div class="col-md-6">

                                <select
                                    name="productos[0][id_producto]"
                                    class="form-select producto-select"
                                >

                                    <option value="">

                                        Selecciona un producto

                                    </option>


                                    @foreach(
                                        $productosVenta ?? []
                                        as $producto
                                    )

                                        <option
                                            value="{{ $producto->id_producto }}"
                                            data-precio="{{ $producto->precio_venta }}"
                                            data-disponibles="{{ $producto->disponibles }}"
                                            @disabled(
                                                $producto->disponibles <= 0
                                            )
                                        >

                                            {{ $producto->nombre_producto }}

                                            -

                                            ${{ number_format(
                                                $producto->precio_venta,
                                                2
                                            ) }}

                                            ({{ $producto->disponibles }} disponibles)

                                        </option>

                                    @endforeach

                                </select>

                            </div>


                            <div class="col-md-2">

                                <input
                                    type="number"
                                    name="productos[0][cantidad]"
                                    class="form-control producto-cantidad"
                                    value="1"
                                    min="1"
                                >

                            </div>


                            <div class="col-md-3">

                                <input
                                    type="text"
                                    class="form-control producto-subtotal"
                                    value="$0.00"
                                    readonly
                                >

                            </div>


                            <div class="col-md-1">

                                <button
                                    type="button"
                                    class="btn btn-outline-danger quitar-producto"
                                >

                                    <i class="bi bi-x-lg"></i>

                                </button>

                            </div>

                        </div>

                    </div>


                    <button
                        type="button"
                        id="agregarProducto"
                        class="btn btn-outline-primary"
                    >

                        <i class="bi bi-plus-lg"></i>

                        Agregar producto

                    </button>

                </div>


                <div
                    id="avisoProductos"
                    class="alert alert-warning d-none"
                ></div>


                <hr>


                <div
                    class="d-flex justify-content-between align-items-center"
                >

                    <h5 class="mb-0">
                        Total de la compra
                    </h5>


                    <h3
                        id="totalProductos"
                        class="mb-0"
                    >
                        $0.00
                    </h3>

                </div>

            </div>


            <div class="modal-footer">

                <button
                    type="button"
                    class="btn btn-outline-secondary"
                    data-bs-dismiss="modal"
                >

                    Cancelar

                </button>


                <button
                    type="submit"
                    id="finalizarProductos"
                    class="btn btn-primary"
                >

                    <i class="bi bi-check-lg"></i>

                    Finalizar venta

                </button>

            </div>

        </form>

    </div>

</div>



<div
    class="modal fade"
    id="ventaServicios"
    tabindex="-1"
    aria-hidden="true"
>

    <div class="modal-dialog modal-xl">

        <form
            id="formVentaServicios"
            class="modal-content"
            method="POST"
            action="{{ route(
                'modulos.store',
                'ticket'
            ) }}"
        >

            @csrf


            <div class="modal-header">

                <h5 class="modal-title">

                    <i class="bi bi-tools me-2"></i>

                    Venta de servicios

                </h5>


                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal"
                ></button>

            </div>


            <div class="modal-body">

                <div class="row g-3 mb-4">

                    <div class="col-md-6">

                        <label class="form-label">
                            Fecha
                        </label>

                        <input
                            type="date"
                            name="fecha"
                            class="form-control"
                            value="{{ date('Y-m-d') }}"
                            required
                        >

                    </div>


                    <div class="col-md-6">

                        <label class="form-label">
                            Empleado
                        </label>


                        @if(
                            (int) session('id_rol') === 2 &&
                            session('id_empleado')
                        )

                            <input
                                type="hidden"
                                name="id_empleado"
                                value="{{ session('id_empleado') }}"
                            >


                            <input
                                type="text"
                                class="form-control"
                                value="{{ $empleadoSesion['nombre'] ?? session('nombre_usuario') }}"
                                readonly
                            >


                            <small class="text-secondary">

                                La venta se registrará con tu usuario.

                            </small>

                        @else

                            <select
                                name="id_empleado"
                                class="form-select"
                                required
                            >

                                <option value="">

                                    Selecciona un empleado

                                </option>


                                @foreach(
                                    $options['id_empleado'] ?? []
                                    as $empleado
                                )

                                    <option
                                        value="{{ $empleado['id'] }}"
                                    >

                                        {{ $empleado['nombre'] }}

                                    </option>

                                @endforeach

                            </select>

                        @endif

                    </div>

                </div>


                <div class="border rounded p-3 mb-4">

                    <h5 class="mb-3">

                        <i class="bi bi-tools me-2"></i>

                        Servicios

                    </h5>


                    <div class="row g-2 mb-2 d-none d-md-flex">

                        <div class="col-md-6">

                            <small class="text-secondary">
                                Servicio
                            </small>

                        </div>


                        <div class="col-md-2">

                            <small class="text-secondary">
                                Cantidad
                            </small>

                        </div>


                        <div class="col-md-3">

                            <small class="text-secondary">
                                Subtotal
                            </small>

                        </div>

                    </div>


                    <div id="serviciosVenta">

                        <div class="row g-2 mb-3 servicio-fila">

                            <div class="col-md-6">

                                <select
                                    name="servicios[0][id_servicio]"
                                    class="form-select servicio-select"
                                >

                                    <option value="">

                                        Selecciona un servicio

                                    </option>


                                    @foreach(
                                        $serviciosVenta ?? []
                                        as $servicio
                                    )

                                        <option
                                            value="{{ $servicio->id_servicio }}"
                                            data-precio="{{ $servicio->precio }}"
                                        >

                                            {{ $servicio->nombre }}

                                        </option>

                                    @endforeach

                                </select>

                            </div>


                            <div class="col-md-2">

                                <input
                                    type="number"
                                    name="servicios[0][cantidad]"
                                    class="form-control servicio-cantidad"
                                    value="1"
                                    min="1"
                                >

                            </div>


                            <div class="col-md-3">

                                <input
                                    type="text"
                                    class="form-control servicio-subtotal"
                                    value="$0.00"
                                    readonly
                                >

                            </div>


                            <div class="col-md-1">

                                <button
                                    type="button"
                                    class="btn btn-outline-danger quitar-servicio"
                                >

                                    <i class="bi bi-x-lg"></i>

                                </button>

                            </div>

                        </div>

                    </div>


                    <button
                        type="button"
                        id="agregarServicio"
                        class="btn btn-outline-primary"
                    >

                        <i class="bi bi-plus-lg"></i>

                        Agregar servicio

                    </button>

                </div>


                <div
                    id="avisoServicios"
                    class="alert alert-warning d-none"
                ></div>


                <hr>


                <div
                    class="d-flex justify-content-between align-items-center"
                >

                    <h5 class="mb-0">
                        Total del servicio
                    </h5>


                    <h3
                        id="totalServicios"
                        class="mb-0"
                    >
                        $0.00
                    </h3>

                </div>

            </div>


            <div class="modal-footer">

                <button
                    type="button"
                    class="btn btn-outline-secondary"
                    data-bs-dismiss="modal"
                >

                    Cancelar

                </button>


                <button
                    type="submit"
                    id="finalizarServicios"
                    class="btn btn-primary"
                >

                    <i class="bi bi-check-lg"></i>

                    Finalizar venta

                </button>

            </div>

        </form>

    </div>

</div>

@endif



<script>

document.addEventListener(
    'DOMContentLoaded',
    function () {

        const buscar =
            document.getElementById(
                'buscarAutomatico'
            );

        const limpiar =
            document.getElementById(
                'limpiarBusqueda'
            );

        const estado =
            document.getElementById(
                'estadoBusqueda'
            );

        const contenedor =
            document.getElementById(
                'contenedorRegistros'
            );

        let temporizador = null;

        let controlador = null;


        async function realizarBusqueda(
            texto
        ) {

            if (!contenedor) {
                return;
            }


            if (controlador) {
                controlador.abort();
            }


            controlador =
                new AbortController();


            estado.classList.remove(
                'd-none'
            );


            const url =
                new URL(
                    window.location.href
                );


            if (texto.trim() === '') {

                url.searchParams.delete(
                    'buscar'
                );

            } else {

                url.searchParams.set(
                    'buscar',
                    texto.trim()
                );
            }


            url.searchParams.delete(
                'page'
            );


            try {

                const respuesta =
                    await fetch(
                        url.toString(),
                        {
                            method: 'GET',
                            headers: {
                                'X-Requested-With':
                                    'XMLHttpRequest'
                            },
                            signal:
                                controlador.signal
                        }
                    );


                if (!respuesta.ok) {
                    return;
                }


                const html =
                    await respuesta.text();


                const parser =
                    new DOMParser();


                const documento =
                    parser.parseFromString(
                        html,
                        'text/html'
                    );


                const nuevoContenedor =
                    documento
                        .getElementById(
                            'contenedorRegistros'
                        );


                if (
                    nuevoContenedor
                ) {

                    contenedor.innerHTML =
                        nuevoContenedor.innerHTML;
                }


                history.replaceState(
                    {},
                    '',
                    url.toString()
                );


                configurarBotonesEliminar();

                configurarPaginacion();

            } catch (error) {

                if (
                    error.name !==
                    'AbortError'
                ) {

                    console.error(
                        error
                    );
                }

            } finally {

                estado.classList.add(
                    'd-none'
                );
            }
        }


        if (buscar) {

            buscar.addEventListener(
                'input',
                function () {

                    clearTimeout(
                        temporizador
                    );


                    temporizador =
                        setTimeout(
                            function () {

                                realizarBusqueda(
                                    buscar.value
                                );

                            },
                            350
                        );
                }
            );


            buscar.addEventListener(
                'keydown',
                function (evento) {

                    if (
                        evento.key ===
                        'Enter'
                    ) {

                        evento
                            .preventDefault();

                        clearTimeout(
                            temporizador
                        );

                        realizarBusqueda(
                            buscar.value
                        );
                    }
                }
            );
        }


        if (limpiar) {

            limpiar.addEventListener(
                'click',
                function () {

                    buscar.value =
                        '';

                    realizarBusqueda(
                        ''
                    );

                    buscar.focus();
                }
            );
        }


        function configurarPaginacion() {

            document
                .querySelectorAll(
                    '#contenedorRegistros .pagination a'
                )
                .forEach(
                    function (enlace) {

                        enlace.addEventListener(
                            'click',
                            async function (
                                evento
                            ) {

                                evento
                                    .preventDefault();


                                const url =
                                    enlace.href;


                                estado
                                    .classList
                                    .remove(
                                        'd-none'
                                    );


                                try {

                                    const respuesta =
                                        await fetch(
                                            url,
                                            {
                                                headers: {
                                                    'X-Requested-With':
                                                        'XMLHttpRequest'
                                                }
                                            }
                                        );


                                    const html =
                                        await respuesta.text();


                                    const documento =
                                        new DOMParser()
                                            .parseFromString(
                                                html,
                                                'text/html'
                                            );


                                    const nuevo =
                                        documento
                                            .getElementById(
                                                'contenedorRegistros'
                                            );


                                    if (nuevo) {

                                        contenedor.innerHTML =
                                            nuevo.innerHTML;
                                    }


                                    history
                                        .replaceState(
                                            {},
                                            '',
                                            url
                                        );


                                    configurarPaginacion();

                                    configurarBotonesEliminar();

                                } finally {

                                    estado
                                        .classList
                                        .add(
                                            'd-none'
                                        );
                                }
                            }
                        );
                    }
                );
        }



        const formEliminar =
            document.getElementById(
                'formEliminar'
            );


        function configurarBotonesEliminar() {

            document
                .querySelectorAll(
                    '.btn-eliminar'
                )
                .forEach(
                    function (boton) {

                        boton.addEventListener(
                            'click',
                            function () {

                                if (
                                    formEliminar
                                ) {

                                    formEliminar.action =
                                        boton.dataset.url;
                                }
                            }
                        );
                    }
                );
        }


        configurarBotonesEliminar();

        configurarPaginacion();



        const productos =
            document.getElementById(
                'productosVenta'
            );


        const agregarProducto =
            document.getElementById(
                'agregarProducto'
            );


        const totalProductos =
            document.getElementById(
                'totalProductos'
            );


        const avisoProductos =
            document.getElementById(
                'avisoProductos'
            );


        const finalizarProductos =
            document.getElementById(
                'finalizarProductos'
            );


        let indiceProducto = 1;


        function calcularProductos() {

            if (!productos) {
                return;
            }


            let total = 0;

            let error = '';

            let hayProducto = false;

            const seleccionados =
                new Set();


            productos
                .querySelectorAll(
                    '.producto-fila'
                )
                .forEach(
                    function (fila) {

                        const select =
                            fila.querySelector(
                                '.producto-select'
                            );


                        const cantidadInput =
                            fila.querySelector(
                                '.producto-cantidad'
                            );


                        const subtotalInput =
                            fila.querySelector(
                                '.producto-subtotal'
                            );


                        const cantidad =
                            Number(
                                cantidadInput.value
                            );


                        const opcion =
                            select
                                .selectedOptions[0];


                        const precio =
                            Number(
                                opcion?.dataset
                                    .precio || 0
                            );


                        const disponibles =
                            Number(
                                opcion?.dataset
                                    .disponibles || 0
                            );


                        let subtotal = 0;


                        if (select.value) {

                            hayProducto = true;


                            if (
                                !Number.isInteger(
                                    cantidad
                                ) ||
                                cantidad < 1
                            ) {

                                error =
                                    'La cantidad debe ser mayor que cero.';
                            }


                            if (
                                seleccionados.has(
                                    select.value
                                )
                            ) {

                                error =
                                    'No puedes agregar el mismo producto dos veces.';
                            }


                            seleccionados.add(
                                select.value
                            );


                            if (
                                cantidad >
                                disponibles
                            ) {

                                error =
                                    'Solo hay ' +
                                    disponibles +
                                    ' unidades disponibles.';
                            }


                            subtotal =
                                precio *
                                cantidad;
                        }


                        subtotalInput.value =
                            '$' +
                            subtotal.toFixed(
                                2
                            );


                        total += subtotal;
                    }
                );


            if (totalProductos) {

                totalProductos.textContent =
                    '$' +
                    total.toFixed(2);
            }


            if (!hayProducto) {

                error =
                    'Debes seleccionar al menos un producto.';
            }


            if (
                avisoProductos &&
                finalizarProductos
            ) {

                if (error) {

                    avisoProductos.textContent =
                        error;

                    avisoProductos
                        .classList
                        .remove(
                            'd-none'
                        );

                    finalizarProductos.disabled =
                        true;

                } else {

                    avisoProductos.textContent =
                        '';

                    avisoProductos
                        .classList
                        .add(
                            'd-none'
                        );

                    finalizarProductos.disabled =
                        false;
                }
            }
        }


        if (
            agregarProducto &&
            productos
        ) {

            agregarProducto
                .addEventListener(
                    'click',
                    function () {

                        const primera =
                            productos
                                .querySelector(
                                    '.producto-fila'
                                );


                        const nueva =
                            primera.cloneNode(
                                true
                            );


                        const select =
                            nueva.querySelector(
                                '.producto-select'
                            );


                        const cantidad =
                            nueva.querySelector(
                                '.producto-cantidad'
                            );


                        const subtotal =
                            nueva.querySelector(
                                '.producto-subtotal'
                            );


                        select.name =
                            'productos[' +
                            indiceProducto +
                            '][id_producto]';


                        cantidad.name =
                            'productos[' +
                            indiceProducto +
                            '][cantidad]';


                        select.value = '';

                        cantidad.value = 1;

                        subtotal.value =
                            '$0.00';


                        productos.appendChild(
                            nueva
                        );


                        indiceProducto++;


                        calcularProductos();
                    }
                );


            productos.addEventListener(
                'change',
                calcularProductos
            );


            productos.addEventListener(
                'input',
                calcularProductos
            );


            productos.addEventListener(
                'click',
                function (evento) {

                    const boton =
                        evento.target.closest(
                            '.quitar-producto'
                        );


                    if (!boton) {
                        return;
                    }


                    const filas =
                        productos
                            .querySelectorAll(
                                '.producto-fila'
                            );


                    if (
                        filas.length > 1
                    ) {

                        boton
                            .closest(
                                '.producto-fila'
                            )
                            .remove();

                    } else {

                        const fila =
                            filas[0];


                        fila
                            .querySelector(
                                '.producto-select'
                            )
                            .value =
                                '';


                        fila
                            .querySelector(
                                '.producto-cantidad'
                            )
                            .value =
                                1;


                        fila
                            .querySelector(
                                '.producto-subtotal'
                            )
                            .value =
                                '$0.00';
                    }


                    calcularProductos();
                }
            );


            calcularProductos();
        }



        const servicios =
            document.getElementById(
                'serviciosVenta'
            );


        const agregarServicio =
            document.getElementById(
                'agregarServicio'
            );


        const totalServicios =
            document.getElementById(
                'totalServicios'
            );


        const avisoServicios =
            document.getElementById(
                'avisoServicios'
            );


        const finalizarServicios =
            document.getElementById(
                'finalizarServicios'
            );


        let indiceServicio = 1;


        function calcularServicios() {

            if (!servicios) {
                return;
            }


            let total = 0;

            let error = '';

            let hayServicio = false;

            const seleccionados =
                new Set();


            servicios
                .querySelectorAll(
                    '.servicio-fila'
                )
                .forEach(
                    function (fila) {

                        const select =
                            fila.querySelector(
                                '.servicio-select'
                            );


                        const cantidadInput =
                            fila.querySelector(
                                '.servicio-cantidad'
                            );


                        const subtotalInput =
                            fila.querySelector(
                                '.servicio-subtotal'
                            );


                        const cantidad =
                            Number(
                                cantidadInput.value
                            );


                        const opcion =
                            select
                                .selectedOptions[0];


                        const precio =
                            Number(
                                opcion?.dataset
                                    .precio || 0
                            );


                        let subtotal = 0;


                        if (select.value) {

                            hayServicio = true;


                            if (
                                !Number.isInteger(
                                    cantidad
                                ) ||
                                cantidad < 1
                            ) {

                                error =
                                    'La cantidad debe ser mayor que cero.';
                            }


                            if (
                                seleccionados.has(
                                    select.value
                                )
                            ) {

                                error =
                                    'No puedes agregar el mismo servicio dos veces.';
                            }


                            seleccionados.add(
                                select.value
                            );


                            subtotal =
                                precio *
                                cantidad;
                        }


                        subtotalInput.value =
                            '$' +
                            subtotal.toFixed(
                                2
                            );


                        total += subtotal;
                    }
                );


            if (totalServicios) {

                totalServicios.textContent =
                    '$' +
                    total.toFixed(2);
            }


            if (!hayServicio) {

                error =
                    'Debes seleccionar al menos un servicio.';
            }


            if (
                avisoServicios &&
                finalizarServicios
            ) {

                if (error) {

                    avisoServicios.textContent =
                        error;

                    avisoServicios
                        .classList
                        .remove(
                            'd-none'
                        );

                    finalizarServicios.disabled =
                        true;

                } else {

                    avisoServicios.textContent =
                        '';

                    avisoServicios
                        .classList
                        .add(
                            'd-none'
                        );

                    finalizarServicios.disabled =
                        false;
                }
            }
        }


        if (
            agregarServicio &&
            servicios
        ) {

            agregarServicio
                .addEventListener(
                    'click',
                    function () {

                        const primera =
                            servicios
                                .querySelector(
                                    '.servicio-fila'
                                );


                        const nueva =
                            primera.cloneNode(
                                true
                            );


                        const select =
                            nueva.querySelector(
                                '.servicio-select'
                            );


                        const cantidad =
                            nueva.querySelector(
                                '.servicio-cantidad'
                            );


                        const subtotal =
                            nueva.querySelector(
                                '.servicio-subtotal'
                            );


                        select.name =
                            'servicios[' +
                            indiceServicio +
                            '][id_servicio]';


                        cantidad.name =
                            'servicios[' +
                            indiceServicio +
                            '][cantidad]';


                        select.value = '';

                        cantidad.value = 1;

                        subtotal.value =
                            '$0.00';


                        servicios.appendChild(
                            nueva
                        );


                        indiceServicio++;


                        calcularServicios();
                    }
                );


            servicios.addEventListener(
                'change',
                calcularServicios
            );


            servicios.addEventListener(
                'input',
                calcularServicios
            );


            servicios.addEventListener(
                'click',
                function (evento) {

                    const boton =
                        evento.target.closest(
                            '.quitar-servicio'
                        );


                    if (!boton) {
                        return;
                    }


                    const filas =
                        servicios
                            .querySelectorAll(
                                '.servicio-fila'
                            );


                    if (
                        filas.length > 1
                    ) {

                        boton
                            .closest(
                                '.servicio-fila'
                            )
                            .remove();

                    } else {

                        const fila =
                            filas[0];


                        fila
                            .querySelector(
                                '.servicio-select'
                            )
                            .value =
                                '';


                        fila
                            .querySelector(
                                '.servicio-cantidad'
                            )
                            .value =
                                1;


                        fila
                            .querySelector(
                                '.servicio-subtotal'
                            )
                            .value =
                                '$0.00';
                    }


                    calcularServicios();
                }
            );


            calcularServicios();
        }

    }
);

</script>


@endsection