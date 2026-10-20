<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $hoy = now()->toDateString();

        $ventasHoy = (float) DB::table('ticket')
            ->whereDate('fecha', $hoy)
            ->sum('total');

        $ticketsHoy = DB::table('ticket')
            ->whereDate('fecha', $hoy)
            ->count();

        $ventasAcumuladas = (float) DB::table('ticket')
            ->sum('total');

        $dineroInvertido = (float) DB::table('entradas')
            ->selectRaw(
                'COALESCE(SUM(cantidad * precio_entrada), 0) as total'
            )
            ->value('total');

        $costosPromedio = DB::table('entradas')
            ->select(
                'id_producto',
                DB::raw(
                    'SUM(cantidad * precio_entrada) /
                    NULLIF(SUM(cantidad), 0) as costo_promedio'
                )
            )
            ->groupBy('id_producto');

        $costoProductosVendidos = (float) DB::table('venta_productos as vp')
            ->leftJoinSub(
                $costosPromedio,
                'cp',
                function ($join) {
                    $join->on(
                        'vp.id_producto',
                        '=',
                        'cp.id_producto'
                    );
                }
            )
            ->selectRaw(
                'COALESCE(
                    SUM(
                        vp.cantidad *
                        COALESCE(cp.costo_promedio, 0)
                    ),
                    0
                ) as total'
            )
            ->value('total');

        $gananciaEstimada =
            $ventasAcumuladas -
            $costoProductosVendidos;

        $entradasProducto = DB::table('entradas')
            ->select(
                'id_producto',
                DB::raw('SUM(cantidad) as cantidad_entrada')
            )
            ->groupBy('id_producto');

        $ventasProducto = DB::table('venta_productos')
            ->select(
                'id_producto',
                DB::raw('SUM(cantidad) as cantidad_vendida')
            )
            ->groupBy('id_producto');

        $existencias = DB::table('productos as p')
            ->leftJoinSub(
                $entradasProducto,
                'ep',
                function ($join) {
                    $join->on(
                        'p.id_producto',
                        '=',
                        'ep.id_producto'
                    );
                }
            )
            ->leftJoinSub(
                $ventasProducto,
                'vp',
                function ($join) {
                    $join->on(
                        'p.id_producto',
                        '=',
                        'vp.id_producto'
                    );
                }
            )
            ->select(
                'p.id_producto',
                'p.nombre_producto',
                DB::raw(
                    'COALESCE(ep.cantidad_entrada, 0) -
                    COALESCE(vp.cantidad_vendida, 0)
                    as disponibles'
                )
            )
            ->orderBy('disponibles')
            ->get();

        $productosPocasExistencias = $existencias
            ->filter(
                fn ($producto) =>
                    (int) $producto->disponibles <= 5
            )
            ->values();

        $cantidadPocasExistencias =
            $productosPocasExistencias->count();

        $productosCriticos =
            $productosPocasExistencias
                ->take(5);

        $productoMasVendido = DB::table('venta_productos as vp')
            ->join(
                'productos as p',
                'vp.id_producto',
                '=',
                'p.id_producto'
            )
            ->select(
                'p.nombre_producto',
                DB::raw('SUM(vp.cantidad) as cantidad')
            )
            ->groupBy(
                'p.id_producto',
                'p.nombre_producto'
            )
            ->orderByDesc('cantidad')
            ->first();

        $servicioMasVendido = DB::table('venta_servicios as vs')
            ->join(
                'servicios as s',
                'vs.id_servicio',
                '=',
                's.id_servicio'
            )
            ->join(
                'tipo_servicios as ts',
                's.id_tipo',
                '=',
                'ts.id_tipo'
            )
            ->select(
                'ts.nombre',
                DB::raw('SUM(vs.cantidad) as cantidad')
            )
            ->groupBy(
                'ts.id_tipo',
                'ts.nombre'
            )
            ->orderByDesc('cantidad')
            ->first();

        $recientes = DB::table('ticket as t')
            ->join(
                'empleados as e',
                't.id_empleado',
                '=',
                'e.id_empleado'
            )
            ->select(
                't.id_ticket',
                't.fecha',
                't.total',
                DB::raw(
                    "TRIM(
                        CONCAT(
                            e.nombre,
                            ' ',
                            e.apellido_paterno,
                            ' ',
                            COALESCE(e.apellido_materno, '')
                        )
                    ) as empleado"
                )
            )
            ->orderByDesc('t.id_ticket')
            ->limit(6)
            ->get();

        foreach ($recientes as $ticket) {

            $tieneProductos = DB::table('venta_productos')
                ->where(
                    'id_ticket',
                    $ticket->id_ticket
                )
                ->exists();

            $tieneServicios = DB::table('venta_servicios')
                ->where(
                    'id_ticket',
                    $ticket->id_ticket
                )
                ->exists();

            if (
                $tieneProductos &&
                $tieneServicios
            ) {

                $ticket->tipo =
                    'Productos y servicios';

            } elseif ($tieneProductos) {

                $ticket->tipo =
                    'Productos';

            } elseif ($tieneServicios) {

                $ticket->tipo =
                    'Servicios';

            } else {

                $ticket->tipo =
                    'Sin detalle';
            }
        }

        return view(
            'dashboard',
            compact(
                'ventasHoy',
                'ticketsHoy',
                'ventasAcumuladas',
                'dineroInvertido',
                'gananciaEstimada',
                'cantidadPocasExistencias',
                'productosCriticos',
                'productoMasVendido',
                'servicioMasVendido',
                'recientes'
            )
        );
    }
}