<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ModuloController extends Controller
{
    private function configs(): array
    {
        return [
            'categorias' => [
                'model' => \App\Models\Categoria::class,
                'pk' => 'id_categoria',
                'fields' => ['nombre'],
                'fks' => []
            ],
            'marcas' => [
                'model' => \App\Models\Marca::class,
                'pk' => 'id_marca',
                'fields' => ['nombre'],
                'fks' => []
            ],
            'empleados' => [
                'model' => \App\Models\Empleado::class,
                'pk' => 'id_empleado',
                'fields' => [
                    'nombre',
                    'apellido_paterno',
                    'apellido_materno'
                ],
                'fks' => []
            ],
            'tipo_servicios' => [
                'model' => \App\Models\TipoServicio::class,
                'pk' => 'id_tipo',
                'fields' => ['nombre'],
                'fks' => []
            ],
            'productos' => [
                'model' => \App\Models\Producto::class,
                'pk' => 'id_producto',
                'fields' => [
                    'nombre_producto',
                    'precio_venta',
                    'id_marca',
                    'id_categoria'
                ],
                'fks' => [
                    'id_marca' => 'marcas',
                    'id_categoria' => 'categorias'
                ]
            ],
            'servicios' => [
                'model' => \App\Models\Servicio::class,
                'pk' => 'id_servicio',
                'fields' => [
                    'id_tipo',
                    'precio'
                ],
                'fks' => [
                    'id_tipo' => 'tipo_servicios'
                ]
            ],
            'entradas' => [
                'model' => \App\Models\Entrada::class,
                'pk' => 'id_entrada',
                'fields' => [
                    'fecha',
                    'cantidad',
                    'precio_entrada',
                    'id_producto'
                ],
                'fks' => [
                    'id_producto' => 'productos'
                ]
            ],
            'ticket' => [
                'model' => \App\Models\Ticket::class,
                'pk' => 'id_ticket',
                'fields' => [
                    'fecha',
                    'id_empleado',
                    'total'
                ],
                'fks' => [
                    'id_empleado' => 'empleados'
                ]
            ],
            'venta_productos' => [
                'model' => \App\Models\VentaProducto::class,
                'pk' => 'id_venta_producto',
                'fields' => [
                    'id_ticket',
                    'id_producto',
                    'cantidad'
                ],
                'fks' => [
                    'id_ticket' => 'ticket',
                    'id_producto' => 'productos'
                ]
            ],
            'venta_servicios' => [
                'model' => \App\Models\VentaServicio::class,
                'pk' => 'id_venta_servicio',
                'fields' => [
                    'id_ticket',
                    'id_servicio',
                    'cantidad'
                ],
                'fks' => [
                    'id_ticket' => 'ticket',
                    'id_servicio' => 'servicios'
                ]
            ]
        ];
    }

    private function config(string $modulo): array
    {
        $configs = $this->configs();

        abort_unless(isset($configs[$modulo]), 404);

        return $configs[$modulo];
    }

    private function options(array $config): array
    {
        $options = [];

        foreach ($config['fks'] as $field => $table) {

            $label = match ($table) {
                'productos' => 'nombre_producto',
                'empleados' => 'nombre',
                'ticket' => 'fecha',
                'servicios' => 'id_servicio',
                default => 'nombre'
            };

            $options[$field] = DB::table($table)
                ->orderBy($label)
                ->get()
                ->map(function ($row) use ($field, $table, $label) {

                    $nombre = (string) $row->{$label};

                    if ($table === 'empleados') {

                        $nombre = trim(
                            $row->nombre . ' ' .
                            $row->apellido_paterno . ' ' .
                            ($row->apellido_materno ?? '')
                        );
                    }

                    if ($table === 'servicios') {

                        $tipo = DB::table('tipo_servicios')
                            ->where(
                                'id_tipo',
                                $row->id_tipo
                            )
                            ->value('nombre');

                        $nombre =
                            $tipo ?? 'Servicio';
                    }

                    if ($table === 'ticket') {

                        $empleado =
                            DB::table('empleados')
                                ->where(
                                    'id_empleado',
                                    $row->id_empleado
                                )
                                ->first();

                        $nombreEmpleado =
                            $empleado
                                ? trim(
                                    $empleado->nombre . ' ' .
                                    $empleado->apellido_paterno . ' ' .
                                    ($empleado->apellido_materno ?? '')
                                )
                                : 'Empleado';

                        $fecha = date(
                            'd/m/Y',
                            strtotime($row->fecha)
                        );

                        $nombre =
                            $fecha .
                            ' - ' .
                            $nombreEmpleado .
                            ' - $' .
                            number_format(
                                (float) $row->total,
                                2
                            );
                    }

                    return [
                        'id' => $row->{$field},
                        'nombre' => $nombre
                    ];
                })
                ->all();
        }

        return $options;
    }

    private function existencias(
        int $idProducto
    ): int {

        $entradas =
            DB::table('entradas')
                ->where(
                    'id_producto',
                    $idProducto
                )
                ->sum('cantidad');

        $ventas =
            DB::table('venta_productos')
                ->where(
                    'id_producto',
                    $idProducto
                )
                ->sum('cantidad');

        return
            (int) $entradas -
            (int) $ventas;
    }

    private function bloquearProductos(
        array $ids
    ): void {

        $ids = array_values(
            array_unique(
                array_map(
                    'intval',
                    $ids
                )
            )
        );

        sort(
            $ids,
            SORT_NUMERIC
        );

        foreach ($ids as $id) {

            DB::table('productos')
                ->where(
                    'id_producto',
                    $id
                )
                ->lockForUpdate()
                ->first();
        }
    }

    private function comprobarExistencias(
        int $idProducto,
        int $cantidad
    ): void {

        $disponibles =
            $this->existencias(
                $idProducto
            );

        if (
            $cantidad >
            $disponibles
        ) {

            $nombre =
                DB::table('productos')
                    ->where(
                        'id_producto',
                        $idProducto
                    )
                    ->value(
                        'nombre_producto'
                    );

            throw ValidationException::withMessages([
                'productos' =>
                    "No hay suficientes unidades de {$nombre}. Disponibles: {$disponibles}."
            ]);
        }
    }

    private function comprobarNoNegativo(
        int $idProducto
    ): void {

        if (
            $this->existencias(
                $idProducto
            ) < 0
        ) {

            throw ValidationException::withMessages([
                'cantidad' =>
                    'Esta operación dejaría existencias negativas.'
            ]);
        }
    }

    private function actualizarTotalTicket(
        int $idTicket
    ): void {

        $totalProductos =
            DB::table('venta_productos')
                ->join(
                    'productos',
                    'venta_productos.id_producto',
                    '=',
                    'productos.id_producto'
                )
                ->where(
                    'venta_productos.id_ticket',
                    $idTicket
                )
                ->sum(
                    DB::raw(
                        'venta_productos.cantidad * productos.precio_venta'
                    )
                );

        $totalServicios =
            DB::table('venta_servicios')
                ->join(
                    'servicios',
                    'venta_servicios.id_servicio',
                    '=',
                    'servicios.id_servicio'
                )
                ->where(
                    'venta_servicios.id_ticket',
                    $idTicket
                )
                ->sum(
                    DB::raw(
                        'venta_servicios.cantidad * servicios.precio'
                    )
                );

        DB::table('ticket')
            ->where(
                'id_ticket',
                $idTicket
            )
            ->update([
                'total' => round(
                    (float) $totalProductos +
                    (float) $totalServicios,
                    2
                )
            ]);
    }

    private function bloquearTickets(
        array $ids
    ): void {

        $ids = array_values(
            array_unique(
                array_map(
                    'intval',
                    $ids
                )
            )
        );

        sort(
            $ids,
            SORT_NUMERIC
        );

        foreach ($ids as $id) {

            DB::table('ticket')
                ->where(
                    'id_ticket',
                    $id
                )
                ->lockForUpdate()
                ->first();
        }
    }

    private function actualizarTicketsProducto(
        int $idProducto
    ): void {

        $ids =
            DB::table('venta_productos')
                ->where(
                    'id_producto',
                    $idProducto
                )
                ->distinct()
                ->pluck(
                    'id_ticket'
                )
                ->all();

        $this->bloquearTickets(
            $ids
        );

        foreach ($ids as $id) {

            $this->actualizarTotalTicket(
                (int) $id
            );
        }
    }

    private function actualizarTicketsServicio(
        int $idServicio
    ): void {

        $ids =
            DB::table('venta_servicios')
                ->where(
                    'id_servicio',
                    $idServicio
                )
                ->distinct()
                ->pluck(
                    'id_ticket'
                )
                ->all();

        $this->bloquearTickets(
            $ids
        );

        foreach ($ids as $id) {

            $this->actualizarTotalTicket(
                (int) $id
            );
        }
    }

    public function index(
        Request $request,
        string $modulo
    ) {

        $config =
            $this->config(
                $modulo
            );

        $query =
            $config['model']::query();

        $buscar = trim(
            (string) $request->query(
                'buscar',
                ''
            )
        );

        if (
            $buscar !== ''
        ) {

            $textFields =
                array_filter(
                    $config['fields'],
                    fn ($field) =>
                        in_array(
                            $field,
                            [
                                'nombre',
                                'nombre_producto',
                                'apellido_paterno',
                                'apellido_materno'
                            ]
                        )
                );

            if ($textFields) {

                $query->where(
                    function ($q) use (
                        $textFields,
                        $buscar
                    ) {

                        foreach (
                            $textFields
                            as $field
                        ) {

                            $q->orWhere(
                                $field,
                                'like',
                                '%' .
                                $buscar .
                                '%'
                            );
                        }
                    }
                );
            }
        }

        $registros =
            $query
                ->orderByDesc(
                    $config['pk']
                )
                ->paginate(12)
                ->withQueryString();

        $productosVenta =
            collect();

        $serviciosVenta =
            collect();

        if (
            $modulo === 'ticket'
        ) {

            $productosVenta =
                DB::table('productos')
                    ->select(
                        'id_producto',
                        'nombre_producto',
                        'precio_venta'
                    )
                    ->orderBy(
                        'nombre_producto'
                    )
                    ->get()
                    ->map(
                        function (
                            $producto
                        ) {

                            $producto->disponibles =
                                $this->existencias(
                                    (int)
                                    $producto->id_producto
                                );

                            return $producto;
                        }
                    );

            $serviciosVenta =
                DB::table('servicios')
                    ->join(
                        'tipo_servicios',
                        'servicios.id_tipo',
                        '=',
                        'tipo_servicios.id_tipo'
                    )
                    ->select(
                        'servicios.id_servicio',
                        'servicios.precio',
                        'tipo_servicios.nombre as nombre'
                    )
                    ->orderBy(
                        'tipo_servicios.nombre'
                    )
                    ->get();
        }

        if (
            $modulo === 'productos'
        ) {

            foreach (
                $registros
                as $producto
            ) {

                $producto->disponibles =
                    $this->existencias(
                        (int)
                        $producto->id_producto
                    );
            }
        }

        return view(
            'modulos.index',
            compact(
                'modulo',
                'config',
                'registros',
                'buscar',
                'productosVenta',
                'serviciosVenta'
            ) + [
                'options' =>
                    $this->options(
                        $config
                    )
            ]
        );
    }

    private function rules(
        string $modulo,
        array $config,
        ?int $id = null
    ): array {

        $rules = [];

        foreach (
            $config['fields']
            as $field
        ) {

            if (
                $modulo === 'ticket' &&
                $field === 'total'
            ) {

                continue;
            }

            if (
                isset(
                    $config['fks'][$field]
                )
            ) {

                $rules[$field] = [
                    'required',
                    'integer',

                    Rule::exists(
                        $config['fks'][$field],
                        $field
                    )
                ];

            } elseif (
                $field === 'fecha'
            ) {

                $rules[$field] = [
                    'required',
                    'date'
                ];

            } elseif (
                $field === 'cantidad'
            ) {

                $rules[$field] = [
                    'required',
                    'integer',
                    'min:1'
                ];

            } elseif (
                str_starts_with(
                    $field,
                    'precio'
                )
            ) {

                $rules[$field] = [
                    'required',
                    'numeric',
                    'min:0'
                ];

            } else {

                $rules[$field] = [
                    $field ===
                    'apellido_materno'
                        ? 'nullable'
                        : 'required',

                    'string',
                    'max:150'
                ];

                if (
                    $field === 'nombre' &&
                    in_array(
                        $modulo,
                        [
                            'marcas',
                            'categorias',
                            'tipo_servicios'
                        ]
                    )
                ) {

                    $rules[$field][] =
                        Rule::unique(
                            $modulo,
                            'nombre'
                        )
                        ->ignore(
                            $id,
                            $config['pk']
                        );
                }
            }
        }

        return $rules;
    }

    public function store(
        Request $request,
        string $modulo
    ) {

        $config =
            $this->config(
                $modulo
            );

        if (
            $modulo === 'ticket'
        ) {

            $esEmpleado =
                (int)
                session('id_rol') === 2;

            $reglas = [

                'fecha' => [
                    'required',
                    'date'
                ],

                'productos' => [
                    'nullable',
                    'array'
                ],

                'productos.*.id_producto' => [
                    'nullable',
                    'integer',
                    'distinct',

                    Rule::exists(
                        'productos',
                        'id_producto'
                    )
                ],

                'productos.*.cantidad' => [
                    'nullable',
                    'integer',
                    'min:1'
                ],

                'servicios' => [
                    'nullable',
                    'array'
                ],

                'servicios.*.id_servicio' => [
                    'nullable',
                    'integer',
                    'distinct',

                    Rule::exists(
                        'servicios',
                        'id_servicio'
                    )
                ],

                'servicios.*.cantidad' => [
                    'nullable',
                    'integer',
                    'min:1'
                ]
            ];

            if (
                !$esEmpleado
            ) {

                $reglas['id_empleado'] = [
                    'required',
                    'integer',

                    Rule::exists(
                        'empleados',
                        'id_empleado'
                    )
                ];
            }

            $data =
                $request->validate(
                    $reglas
                );

            $productos =
                collect(
                    $data['productos'] ??
                    []
                )
                ->filter(
                    function (
                        $item
                    ) {

                        return !empty(
                            $item['id_producto'] ??
                            null
                        );
                    }
                )
                ->map(
                    function (
                        $item
                    ) {

                        return [
                            'id_producto' =>
                                (int)
                                $item['id_producto'],

                            'cantidad' =>
                                (int)
                                (
                                    $item['cantidad']
                                    ?? 1
                                )
                        ];
                    }
                )
                ->values()
                ->all();

            $servicios =
                collect(
                    $data['servicios'] ??
                    []
                )
                ->filter(
                    function (
                        $item
                    ) {

                        return !empty(
                            $item['id_servicio']
                            ?? null
                        );
                    }
                )
                ->map(
                    function (
                        $item
                    ) {

                        return [
                            'id_servicio' =>
                                (int)
                                $item['id_servicio'],

                            'cantidad' =>
                                (int)
                                (
                                    $item['cantidad']
                                    ?? 1
                                )
                        ];
                    }
                )
                ->values()
                ->all();

            if (
                empty($productos) &&
                empty($servicios)
            ) {

                throw ValidationException::withMessages([
                    'venta' =>
                        'Debes agregar por lo menos un producto o un servicio.'
                ]);
            }

            if (
                $esEmpleado
            ) {

                $idEmpleadoSesion =
                    (int)
                    session(
                        'id_empleado'
                    );

                if (
                    $idEmpleadoSesion <= 0
                ) {

                    throw ValidationException::withMessages([
                        'id_empleado' =>
                            'Tu usuario no está relacionado con un empleado.'
                    ]);
                }

                $existeEmpleado =
                    DB::table(
                        'empleados'
                    )
                    ->where(
                        'id_empleado',
                        $idEmpleadoSesion
                    )
                    ->exists();

                if (
                    !$existeEmpleado
                ) {

                    throw ValidationException::withMessages([
                        'id_empleado' =>
                            'El empleado relacionado con tu usuario no existe.'
                    ]);
                }

                $data['id_empleado'] =
                    $idEmpleadoSesion;
            }

            $idTicket =
                DB::transaction(
                    function () use (
                        $data,
                        $productos,
                        $servicios
                    ) {

                        $idsProductos =
                            array_column(
                                $productos,
                                'id_producto'
                            );

                        if (
                            !empty(
                                $idsProductos
                            )
                        ) {

                            $this
                                ->bloquearProductos(
                                    $idsProductos
                                );

                            foreach (
                                $productos
                                as $item
                            ) {

                                $this
                                    ->comprobarExistencias(
                                        (int)
                                        $item['id_producto'],

                                        (int)
                                        $item['cantidad']
                                    );
                            }
                        }

                        $idTicket =
                            DB::table(
                                'ticket'
                            )
                            ->insertGetId([
                                'fecha' =>
                                    $data['fecha'],

                                'id_empleado' =>
                                    $data['id_empleado'],

                                'total' =>
                                    0
                            ]);

                        foreach (
                            $productos
                            as $item
                        ) {

                            DB::table(
                                'venta_productos'
                            )
                            ->insert([
                                'id_ticket' =>
                                    $idTicket,

                                'id_producto' =>
                                    $item['id_producto'],

                                'cantidad' =>
                                    $item['cantidad']
                            ]);
                        }

                        foreach (
                            $servicios
                            as $item
                        ) {

                            DB::table(
                                'venta_servicios'
                            )
                            ->insert([
                                'id_ticket' =>
                                    $idTicket,

                                'id_servicio' =>
                                    $item['id_servicio'],

                                'cantidad' =>
                                    $item['cantidad']
                            ]);
                        }

                        $this
                            ->actualizarTotalTicket(
                                $idTicket
                            );

                        return $idTicket;
                    },
                    3
                );

            return redirect()
                ->route(
                    'modulos.index',
                    'ticket'
                )
                ->with(
                    'ok',
                    'Venta registrada correctamente.'
                );
        }

        $data =
            $request->validate(
                $this->rules(
                    $modulo,
                    $config
                )
            );

        DB::transaction(
            function () use (
                $modulo,
                $config,
                $data
            ) {

                if (
                    $modulo ===
                    'venta_productos'
                ) {

                    $idProducto =
                        (int)
                        $data['id_producto'];

                    $this
                        ->bloquearProductos([
                            $idProducto
                        ]);

                    $this
                        ->comprobarExistencias(
                            $idProducto,

                            (int)
                            $data['cantidad']
                        );

                    $this
                        ->bloquearTickets([
                            $data['id_ticket']
                        ]);
                }

                if (
                    $modulo ===
                    'venta_servicios'
                ) {

                    $this
                        ->bloquearTickets([
                            $data['id_ticket']
                        ]);
                }

                $config['model']::create(
                    $data
                );

                if (
                    in_array(
                        $modulo,
                        [
                            'venta_productos',
                            'venta_servicios'
                        ]
                    )
                ) {

                    $this
                        ->actualizarTotalTicket(
                            (int)
                            $data['id_ticket']
                        );
                }
            },
            3
        );

        return back()->with(
            'ok',
            'Registro guardado correctamente.'
        );
    }

    public function update(
        Request $request,
        string $modulo,
        int $id
    ) {

        $config =
            $this->config(
                $modulo
            );

        $data =
            $request->validate(
                $this->rules(
                    $modulo,
                    $config,
                    $id
                )
            );

        DB::transaction(
            function () use (
                $modulo,
                $config,
                $id,
                $data
            ) {

                $record =
                    $config['model']
                        ::findOrFail(
                            $id
                        );

                if (
                    $modulo ===
                    'venta_productos'
                ) {

                    $productoAnterior =
                        (int)
                        $record->id_producto;

                    $productoNuevo =
                        (int)
                        $data['id_producto'];

                    $this
                        ->bloquearProductos([
                            $productoAnterior,
                            $productoNuevo
                        ]);

                    $ticketAnterior =
                        (int)
                        $record->id_ticket;

                    $ticketNuevo =
                        (int)
                        $data['id_ticket'];

                    $this
                        ->bloquearTickets([
                            $ticketAnterior,
                            $ticketNuevo
                        ]);

                    $record->update(
                        $data
                    );

                    $this
                        ->comprobarNoNegativo(
                            $productoAnterior
                        );

                    $this
                        ->comprobarNoNegativo(
                            $productoNuevo
                        );

                    $this
                        ->actualizarTotalTicket(
                            $ticketAnterior
                        );

                    if (
                        $ticketNuevo !==
                        $ticketAnterior
                    ) {

                        $this
                            ->actualizarTotalTicket(
                                $ticketNuevo
                            );
                    }

                    return;
                }

                if (
                    $modulo ===
                    'venta_servicios'
                ) {

                    $ticketAnterior =
                        (int)
                        $record->id_ticket;

                    $ticketNuevo =
                        (int)
                        $data['id_ticket'];

                    $this
                        ->bloquearTickets([
                            $ticketAnterior,
                            $ticketNuevo
                        ]);

                    $record->update(
                        $data
                    );

                    $this
                        ->actualizarTotalTicket(
                            $ticketAnterior
                        );

                    if (
                        $ticketNuevo !==
                        $ticketAnterior
                    ) {

                        $this
                            ->actualizarTotalTicket(
                                $ticketNuevo
                            );
                    }

                    return;
                }

                if (
                    $modulo ===
                    'entradas'
                ) {

                    $productoAnterior =
                        (int)
                        $record->id_producto;

                    $productoNuevo =
                        (int)
                        $data['id_producto'];

                    $this
                        ->bloquearProductos([
                            $productoAnterior,
                            $productoNuevo
                        ]);

                    $record->update(
                        $data
                    );

                    $this
                        ->comprobarNoNegativo(
                            $productoAnterior
                        );

                    $this
                        ->comprobarNoNegativo(
                            $productoNuevo
                        );

                    return;
                }

                if (
                    $modulo ===
                    'productos'
                ) {

                    $this
                        ->bloquearProductos([
                            $id
                        ]);
                }

                $record->update(
                    $data
                );

                if (
                    $modulo ===
                    'productos'
                ) {

                    $this
                        ->actualizarTicketsProducto(
                            $id
                        );
                }

                if (
                    $modulo ===
                    'servicios'
                ) {

                    $this
                        ->actualizarTicketsServicio(
                            $id
                        );
                }
            },
            3
        );

        return back()->with(
            'ok',
            'Registro actualizado.'
        );
    }

    public function destroy(
        string $modulo,
        int $id
    ) {

        $config =
            $this->config(
                $modulo
            );

        try {

            DB::transaction(
                function () use (
                    $modulo,
                    $config,
                    $id
                ) {

                    $record =
                        $config['model']
                            ::findOrFail(
                                $id
                            );

                    if (
                        $modulo ===
                        'venta_productos'
                    ) {

                        $idProducto =
                            (int)
                            $record->id_producto;

                        $idTicket =
                            (int)
                            $record->id_ticket;

                        $this
                            ->bloquearProductos([
                                $idProducto
                            ]);

                        $this
                            ->bloquearTickets([
                                $idTicket
                            ]);

                        $record->delete();

                        $this
                            ->actualizarTotalTicket(
                                $idTicket
                            );

                        return;
                    }

                    if (
                        $modulo ===
                        'venta_servicios'
                    ) {

                        $idTicket =
                            (int)
                            $record->id_ticket;

                        $this
                            ->bloquearTickets([
                                $idTicket
                            ]);

                        $record->delete();

                        $this
                            ->actualizarTotalTicket(
                                $idTicket
                            );

                        return;
                    }

                    if (
                        $modulo ===
                        'entradas'
                    ) {

                        $idProducto =
                            (int)
                            $record->id_producto;

                        $this
                            ->bloquearProductos([
                                $idProducto
                            ]);

                        $record->delete();

                        $this
                            ->comprobarNoNegativo(
                                $idProducto
                            );

                        return;
                    }

                    $record->delete();
                },
                3
            );

        } catch (
            \Illuminate\Database\QueryException
            $e
        ) {

            return back()->with(
                'error',
                'No se puede eliminar porque existen registros relacionados.'
            );
        }

        return back()->with(
            'ok',
            'Registro eliminado.'
        );
    }
}