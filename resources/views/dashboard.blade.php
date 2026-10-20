@extends('layouts.app')

@section('content')

@php
    $permisosUsuario =
        session(
            'permisos_usuario',
            []
        );

    $esAdministrador =
        (int) session('id_rol') === 1;

    $puede = function ($permiso) use (
        $permisosUsuario,
        $esAdministrador
    ) {
        return
            $esAdministrador ||
            in_array(
                $permiso,
                $permisosUsuario
            );
    };
@endphp


<style>
    .dashboard-card {
        border: 0;
        border-radius: 18px;
        box-shadow: 0 5px 18px rgba(0, 0, 0, .06);
    }

    .dashboard-icon {
        width: 54px;
        height: 54px;
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        flex-shrink: 0;
    }

    .icon-ventas {
        background: #eef8f3;
        color: #21845b;
    }

    .icon-tickets {
        background: #eef5ff;
        color: #3569b8;
    }

    .icon-ganancia {
        background: #fff7e8;
        color: #c38313;
    }

    .icon-inventario {
        background: #fff0f0;
        color: #c14444;
    }

    .dato-principal {
        font-size: 29px;
        font-weight: 700;
        line-height: 1.2;
        color: #172434;
    }

    .dato-etiqueta {
        color: #6c757d;
        font-size: 14px;
    }

    .resumen-financiero {
        background:
            linear-gradient(
                135deg,
                #102d46,
                #174662
            );
        color: white;
        border-radius: 18px;
    }

    .resumen-financiero .text-secondary {
        color: rgba(255, 255, 255, .72) !important;
    }

    .financial-item {
        border-right:
            1px solid
            rgba(255, 255, 255, .15);
    }

    .financial-item:last-child {
        border-right: 0;
    }

    .insight-icon {
        width: 46px;
        height: 46px;
        border-radius: 14px;
        background: #f3f6f8;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 21px;
        color: #173b57;
    }

    .critical-row {
        padding: 10px 0;
        border-bottom: 1px solid #edf0f2;
    }

    .critical-row:last-child {
        border-bottom: 0;
    }

    .badge-tipo {
        background: #eef3f7;
        color: #415363;
        font-weight: 500;
    }

    @media (max-width: 767px) {
        .financial-item {
            border-right: 0;
            border-bottom:
                1px solid
                rgba(255, 255, 255, .15);
            padding-bottom: 18px;
            margin-bottom: 18px;
        }

        .financial-item:last-child {
            border-bottom: 0;
            margin-bottom: 0;
            padding-bottom: 0;
        }
    }
</style>



<div
    class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4"
>

    <div>

        <h1 class="page-title mb-1">
            Panel de administración
        </h1>

        <p class="text-secondary mb-0">
            Resumen de la actividad de la papelería
        </p>

    </div>


    @if($puede('ticket.crear'))

        <a
            class="btn btn-gold"
            href="{{ route(
                'modulos.index',
                'ticket'
            ) }}"
        >

            <i class="bi bi-cart-plus me-1"></i>

            Registrar venta

        </a>

    @endif

</div>



@if($puede('ticket.ver'))

<div class="row g-3 mb-4">


    <div class="col-12 col-sm-6 col-xl-3">

        <div
            class="card dashboard-card p-4 h-100"
        >

            <div
                class="d-flex justify-content-between align-items-start"
            >

                <div>

                    <div class="dato-etiqueta">
                        Ventas de hoy
                    </div>

                    <div
                        class="dato-principal mt-2"
                    >

                        ${{
                            number_format(
                                $ventasHoy,
                                2
                            )
                        }}

                    </div>

                    <small class="text-secondary">
                        Ingresos registrados hoy
                    </small>

                </div>


                <div
                    class="dashboard-icon icon-ventas"
                >

                    <i class="bi bi-cash-stack"></i>

                </div>

            </div>

        </div>

    </div>



    <div class="col-12 col-sm-6 col-xl-3">

        <div
            class="card dashboard-card p-4 h-100"
        >

            <div
                class="d-flex justify-content-between align-items-start"
            >

                <div>

                    <div class="dato-etiqueta">
                        Tickets de hoy
                    </div>

                    <div
                        class="dato-principal mt-2"
                    >

                        {{
                            number_format(
                                $ticketsHoy
                            )
                        }}

                    </div>

                    <small class="text-secondary">
                        Ventas realizadas hoy
                    </small>

                </div>


                <div
                    class="dashboard-icon icon-tickets"
                >

                    <i class="bi bi-receipt"></i>

                </div>

            </div>

        </div>

    </div>



    <div class="col-12 col-sm-6 col-xl-3">

        <div
            class="card dashboard-card p-4 h-100"
        >

            <div
                class="d-flex justify-content-between align-items-start"
            >

                <div>

                    <div class="dato-etiqueta">
                        Ganancia estimada
                    </div>

                    <div
                        class="dato-principal mt-2"
                    >

                        ${{
                            number_format(
                                $gananciaEstimada,
                                2
                            )
                        }}

                    </div>

                    <small class="text-secondary">
                        Según costos de productos vendidos
                    </small>

                </div>


                <div
                    class="dashboard-icon icon-ganancia"
                >

                    <i class="bi bi-graph-up-arrow"></i>

                </div>

            </div>

        </div>

    </div>



    <div class="col-12 col-sm-6 col-xl-3">

        <div
            class="card dashboard-card p-4 h-100"
        >

            <div
                class="d-flex justify-content-between align-items-start"
            >

                <div>

                    <div class="dato-etiqueta">
                        Inventario crítico
                    </div>

                    <div
                        class="dato-principal mt-2"
                    >

                        {{
                            number_format(
                                $cantidadPocasExistencias
                            )
                        }}

                    </div>

                    <small class="text-secondary">
                        Productos con 5 o menos unidades
                    </small>

                </div>


                <div
                    class="dashboard-icon icon-inventario"
                >

                    <i class="bi bi-exclamation-triangle"></i>

                </div>

            </div>

        </div>

    </div>

</div>



<div
    class="resumen-financiero p-4 mb-4"
>

    <div
        class="d-flex align-items-center gap-2 mb-4"
    >

        <i class="bi bi-wallet2 fs-4"></i>

        <div>

            <h5 class="mb-0">
                Resumen financiero
            </h5>

            <small class="text-secondary">
                Información general de ingresos e inversión
            </small>

        </div>

    </div>


    <div class="row g-0">

        <div
            class="col-md-4 financial-item px-md-4"
        >

            <small class="text-secondary">
                Dinero invertido
            </small>

            <h3 class="fw-bold mt-2 mb-1">

                ${{
                    number_format(
                        $dineroInvertido,
                        2
                    )
                }}

            </h3>

            <small class="text-secondary">
                Compras de mercancía registradas
            </small>

        </div>


        <div
            class="col-md-4 financial-item px-md-4"
        >

            <small class="text-secondary">
                Ventas acumuladas
            </small>

            <h3 class="fw-bold mt-2 mb-1">

                ${{
                    number_format(
                        $ventasAcumuladas,
                        2
                    )
                }}

            </h3>

            <small class="text-secondary">
                Total ingresado por tickets
            </small>

        </div>


        <div
            class="col-md-4 financial-item px-md-4"
        >

            <small class="text-secondary">
                Ganancia estimada
            </small>

            <h3 class="fw-bold mt-2 mb-1">

                ${{
                    number_format(
                        $gananciaEstimada,
                        2
                    )
                }}

            </h3>

            <small class="text-secondary">
                Ventas menos costo estimado de productos vendidos
            </small>

        </div>

    </div>

</div>

@endif



<div class="row g-3 mb-4">


    <div class="col-lg-6">

        <div
            class="card dashboard-card p-4 h-100"
        >

            <div
                class="d-flex align-items-center gap-3 mb-4"
            >

                <div class="insight-icon">

                    <i class="bi bi-trophy"></i>

                </div>


                <div>

                    <h5 class="mb-0">
                        Lo más vendido
                    </h5>

                    <small class="text-secondary">
                        Productos y servicios con mayor movimiento
                    </small>

                </div>

            </div>


            <div class="row g-3">

                <div class="col-md-6">

                    <div
                        class="border rounded-3 p-3 h-100"
                    >

                        <div
                            class="d-flex align-items-center gap-2 mb-3"
                        >

                            <i
                                class="bi bi-box-seam fs-5"
                            ></i>

                            <span class="fw-semibold">
                                Producto
                            </span>

                        </div>


                        @if($productoMasVendido)

                            <h6 class="mb-1">

                                {{
                                    $productoMasVendido
                                        ->nombre_producto
                                }}

                            </h6>

                            <div
                                class="fs-4 fw-bold"
                            >

                                {{
                                    number_format(
                                        $productoMasVendido
                                            ->cantidad
                                    )
                                }}

                            </div>

                            <small class="text-secondary">
                                unidades vendidas
                            </small>

                        @else

                            <span class="text-secondary">
                                Aún no hay ventas.
                            </span>

                        @endif

                    </div>

                </div>


                <div class="col-md-6">

                    <div
                        class="border rounded-3 p-3 h-100"
                    >

                        <div
                            class="d-flex align-items-center gap-2 mb-3"
                        >

                            <i
                                class="bi bi-tools fs-5"
                            ></i>

                            <span class="fw-semibold">
                                Servicio
                            </span>

                        </div>


                        @if($servicioMasVendido)

                            <h6 class="mb-1">

                                {{
                                    $servicioMasVendido
                                        ->nombre
                                }}

                            </h6>

                            <div
                                class="fs-4 fw-bold"
                            >

                                {{
                                    number_format(
                                        $servicioMasVendido
                                            ->cantidad
                                    )
                                }}

                            </div>

                            <small class="text-secondary">
                                servicios registrados
                            </small>

                        @else

                            <span class="text-secondary">
                                Aún no hay servicios vendidos.
                            </span>

                        @endif

                    </div>

                </div>

            </div>

        </div>

    </div>



    <div class="col-lg-6">

        <div
            class="card dashboard-card p-4 h-100"
        >

            <div
                class="d-flex justify-content-between align-items-center mb-3"
            >

                <div
                    class="d-flex align-items-center gap-3"
                >

                    <div class="insight-icon">

                        <i
                            class="bi bi-box-seam"
                        ></i>

                    </div>


                    <div>

                        <h5 class="mb-0">
                            Productos por reabastecer
                        </h5>

                        <small class="text-secondary">
                            Existencias más bajas
                        </small>

                    </div>

                </div>


                <span
                    class="badge bg-danger-subtle text-danger"
                >

                    {{
                        $cantidadPocasExistencias
                    }}

                </span>

            </div>


            @forelse(
                $productosCriticos
                as $producto
            )

                <div
                    class="critical-row d-flex justify-content-between align-items-center gap-3"
                >

                    <div>

                        <div class="fw-semibold">

                            {{
                                $producto
                                    ->nombre_producto
                            }}

                        </div>

                        <small class="text-secondary">

                            Requiere revisión de inventario

                        </small>

                    </div>


                    <span
                        class="badge {{ $producto->disponibles <= 0 ? 'bg-danger' : 'bg-warning text-dark' }}"
                    >

                        {{
                            $producto
                                ->disponibles
                        }}

                        disponibles

                    </span>

                </div>

            @empty

                <div
                    class="text-center py-4 text-secondary"
                >

                    <i
                        class="bi bi-check-circle fs-2 d-block mb-2"
                    ></i>

                    No hay productos con pocas existencias.

                </div>

            @endforelse


            @if($puede('productos.ver'))

                <div class="mt-3">

                    <a
                        href="{{ route(
                            'modulos.index',
                            'productos'
                        ) }}"
                        class="text-decoration-none"
                    >

                        Ver productos
                        <i class="bi bi-arrow-right"></i>

                    </a>

                </div>

            @endif

        </div>

    </div>

</div>



@if($puede('ticket.ver'))

<div
    class="card dashboard-card p-4"
>

    <div
        class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3"
    >

        <div
            class="d-flex align-items-center gap-3"
        >

            <div class="insight-icon">

                <i
                    class="bi bi-clock-history"
                ></i>

            </div>


            <div>

                <h5 class="mb-0">
                    Ventas recientes
                </h5>

                <small class="text-secondary">
                    Últimas operaciones registradas
                </small>

            </div>

        </div>


        <a
            href="{{ route(
                'modulos.index',
                'ticket'
            ) }}"
            class="text-decoration-none"
        >

            Ver todas

            <i class="bi bi-arrow-right"></i>

        </a>

    </div>


    <div class="table-responsive">

        <table
            class="table table-hover align-middle mb-0"
        >

            <thead>

                <tr>

                    <th>
                        Fecha
                    </th>

                    <th>
                        Empleado
                    </th>

                    <th>
                        Tipo de venta
                    </th>

                    <th>
                        Total
                    </th>

                    <th></th>

                </tr>

            </thead>


            <tbody>

                @forelse(
                    $recientes
                    as $ticket
                )

                    <tr>

                        <td>

                            {{
                                date(
                                    'd/m/Y',
                                    strtotime(
                                        $ticket->fecha
                                    )
                                )
                            }}

                        </td>


                        <td>

                            {{
                                $ticket->empleado
                            }}

                        </td>


                        <td>

                            <span
                                class="badge badge-tipo"
                            >

                                {{
                                    $ticket->tipo
                                }}

                            </span>

                        </td>


                        <td class="fw-semibold">

                            ${{
                                number_format(
                                    $ticket->total,
                                    2
                                )
                            }}

                        </td>


                        <td class="text-end">

                            <a
                                href="{{ route(
                                    'tickets.show',
                                    $ticket->id_ticket
                                ) }}"
                                class="btn btn-sm btn-outline-primary"
                            >

                                <i class="bi bi-eye"></i>

                                Detalle

                            </a>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td
                            colspan="5"
                            class="text-center text-secondary py-4"
                        >

                            No hay ventas registradas.

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endif


<div class="mt-3">

    <small class="text-secondary">

        <i class="bi bi-info-circle me-1"></i>

        La ganancia mostrada es estimada.
        Se calcula con los costos de entrada disponibles.
        Actualmente no se registran gastos operativos
        ni costos asociados a los servicios.

    </small>

</div>

@endsection