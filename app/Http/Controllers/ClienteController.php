<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ClienteController extends Controller
{
    private function validarCliente()
    {
        if ((int) session('id_rol') !== 4) {
            abort(
                403,
                'Esta sección es exclusiva para clientes.'
            );
        }

        $cliente = Cliente::soloClientes()
            ->where(
                'id_usuario',
                session('id_usuario')
            )
            ->first();

        if (!$cliente) {
            abort(
                403,
                'La cuenta no corresponde a un cliente.'
            );
        }

        return $cliente;
    }


    private function consultaProductos()
    {
        $entradas = DB::table('entradas')
            ->select(
                'id_producto',
                DB::raw(
                    'SUM(cantidad) as cantidad_entrada'
                )
            )
            ->groupBy('id_producto');


        $ventas = DB::table('venta_productos')
            ->select(
                'id_producto',
                DB::raw(
                    'SUM(cantidad) as cantidad_vendida'
                )
            )
            ->groupBy('id_producto');


        return DB::table('productos as p')
            ->join(
                'marcas as m',
                'p.id_marca',
                '=',
                'm.id_marca'
            )
            ->join(
                'categorias as c',
                'p.id_categoria',
                '=',
                'c.id_categoria'
            )
            ->leftJoinSub(
                $entradas,
                'e',
                function ($join) {
                    $join->on(
                        'p.id_producto',
                        '=',
                        'e.id_producto'
                    );
                }
            )
            ->leftJoinSub(
                $ventas,
                'v',
                function ($join) {
                    $join->on(
                        'p.id_producto',
                        '=',
                        'v.id_producto'
                    );
                }
            )
            ->select(
                'p.id_producto',
                'p.nombre_producto',
                'p.precio_venta',
                'p.id_marca',
                'p.id_categoria',
                'm.nombre as marca',
                'c.nombre as categoria',

                DB::raw(
                    '
                    COALESCE(e.cantidad_entrada, 0)
                    -
                    COALESCE(v.cantidad_vendida, 0)
                    as disponibles
                    '
                )
            );
    }


    public function inicio()
    {
        $cliente = $this->validarCliente();


        $productos = $this
            ->consultaProductos()
            ->whereRaw(
                '
                COALESCE(e.cantidad_entrada, 0)
                -
                COALESCE(v.cantidad_vendida, 0)
                > 0
                '
            )
            ->orderByDesc('disponibles')
            ->limit(6)
            ->get();


        $servicios = DB::table('servicios as s')
            ->join(
                'tipo_servicios as ts',
                's.id_tipo',
                '=',
                'ts.id_tipo'
            )
            ->select(
                's.id_servicio',
                's.precio',
                'ts.nombre'
            )
            ->orderBy('ts.nombre')
            ->limit(4)
            ->get();


        $cantidadProductos = $this
            ->consultaProductos()
            ->whereRaw(
                '
                COALESCE(e.cantidad_entrada, 0)
                -
                COALESCE(v.cantidad_vendida, 0)
                > 0
                '
            )
            ->count();


        $cantidadServicios = DB::table('servicios')
            ->count();


        return view(
            'cliente.inicio',
            compact(
                'cliente',
                'productos',
                'servicios',
                'cantidadProductos',
                'cantidadServicios'
            )
        );
    }


    public function productos(Request $request)
    {
        $cliente = $this->validarCliente();


        $buscar = trim(
            $request->get(
                'buscar',
                ''
            )
        );


        $consulta = $this->consultaProductos();


        if ($buscar !== '') {

            $consulta->where(
                function ($query) use ($buscar) {

                    $query
                        ->where(
                            'p.nombre_producto',
                            'like',
                            '%' . $buscar . '%'
                        )
                        ->orWhere(
                            'm.nombre',
                            'like',
                            '%' . $buscar . '%'
                        )
                        ->orWhere(
                            'c.nombre',
                            'like',
                            '%' . $buscar . '%'
                        );
                }
            );
        }


        $productos = $consulta
            ->orderBy(
                'p.nombre_producto'
            )
            ->get();


        return view(
            'cliente.productos',
            compact(
                'cliente',
                'productos',
                'buscar'
            )
        );
    }


    public function productoDetalle($id)
    {
        $cliente = $this->validarCliente();


        $producto = $this
            ->consultaProductos()
            ->where(
                'p.id_producto',
                $id
            )
            ->first();


        if (!$producto) {
            abort(
                404,
                'Producto no encontrado.'
            );
        }


        $relacionados = $this
            ->consultaProductos()
            ->where(
                'p.id_categoria',
                $producto->id_categoria
            )
            ->where(
                'p.id_producto',
                '<>',
                $producto->id_producto
            )
            ->whereRaw(
                '
                COALESCE(e.cantidad_entrada, 0)
                -
                COALESCE(v.cantidad_vendida, 0)
                > 0
                '
            )
            ->orderBy(
                'p.nombre_producto'
            )
            ->limit(4)
            ->get();


        return view(
            'cliente.producto-detalle',
            compact(
                'cliente',
                'producto',
                'relacionados'
            )
        );
    }


    public function servicios(Request $request)
    {
        $cliente = $this->validarCliente();


        $buscar = trim(
            $request->get(
                'buscar',
                ''
            )
        );


        $consulta = DB::table('servicios as s')
            ->join(
                'tipo_servicios as ts',
                's.id_tipo',
                '=',
                'ts.id_tipo'
            )
            ->select(
                's.id_servicio',
                's.precio',
                'ts.nombre'
            );


        if ($buscar !== '') {

            $consulta->where(
                'ts.nombre',
                'like',
                '%' . $buscar . '%'
            );
        }


        $servicios = $consulta
            ->orderBy(
                'ts.nombre'
            )
            ->paginate(12)
            ->withQueryString();


        return view(
            'cliente.servicios',
            compact(
                'cliente',
                'servicios',
                'buscar'
            )
        );
    }
}