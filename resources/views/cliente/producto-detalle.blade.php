@extends('layouts.cliente')

@section(
    'title',
    $producto->nombre_producto . ' | Papelería JEHA'
)


@php

    $texto =
        strtolower(
            ($producto->nombre_producto ?? '')
            . ' '
            . ($producto->categoria ?? '')
        );


    if (
        str_contains(
            $texto,
            'tijera'
        )
    ) {

        $icono =
            'bi-scissors';

    } elseif (
        str_contains(
            $texto,
            'cuaderno'
        )
        ||
        str_contains(
            $texto,
            'libreta'
        )
    ) {

        $icono =
            'bi-journal-bookmark';

    } elseif (
        str_contains(
            $texto,
            'lapiz'
        )
        ||
        str_contains(
            $texto,
            'lápiz'
        )
        ||
        str_contains(
            $texto,
            'pluma'
        )
        ||
        str_contains(
            $texto,
            'boligrafo'
        )
        ||
        str_contains(
            $texto,
            'bolígrafo'
        )
    ) {

        $icono =
            'bi-pencil';

    } elseif (
        str_contains(
            $texto,
            'color'
        )
        ||
        str_contains(
            $texto,
            'marcador'
        )
        ||
        str_contains(
            $texto,
            'plumon'
        )
        ||
        str_contains(
            $texto,
            'plumón'
        )
    ) {

        $icono =
            'bi-palette';

    } elseif (
        str_contains(
            $texto,
            'usb'
        )
        ||
        str_contains(
            $texto,
            'memoria'
        )
    ) {

        $icono =
            'bi-usb-drive';

    } elseif (
        str_contains(
            $texto,
            'carpeta'
        )
    ) {

        $icono =
            'bi-folder2-open';

    } elseif (
        str_contains(
            $texto,
            'papel'
        )
        ||
        str_contains(
            $texto,
            'hoja'
        )
    ) {

        $icono =
            'bi-file-earmark-text';

    } elseif (
        str_contains(
            $texto,
            'pegamento'
        )
    ) {

        $icono =
            'bi-droplet';

    } else {

        $icono =
            'bi-box-seam';
    }

@endphp



@push('styles')

<style>

    .ruta-producto {
        display: flex;

        align-items: center;

        flex-wrap: wrap;

        gap: 8px;

        margin-bottom: 20px;

        color:
            #758188;

        font-size: 13px;
    }


    .ruta-producto a {
        text-decoration: none;

        color:
            #3F7D73;

        font-weight: 700;
    }


    .producto-detalle {
        display: grid;

        grid-template-columns:
            1fr
            1fr;

        overflow: hidden;

        margin-bottom: 38px;

        background: white;

        border:
            1px solid
            #E0E7E4;

        border-radius: 27px;

        box-shadow:
            0 15px 40px
            rgba(
                21,
                59,
                74,
                .11
            );
    }


    /*
    |--------------------------------------------------------------------------
    | PRODUCTO VISUAL
    |--------------------------------------------------------------------------
    */

    .producto-imagen {
        position: relative;

        min-height: 560px;

        display: flex;

        align-items: center;

        justify-content: center;

        overflow: hidden;

        background:
            linear-gradient(
                145deg,
                #F8F0E1,
                #EDF6F3
            );
    }


    .producto-imagen::before {
        content: '';

        position: absolute;

        width: 390px;
        height: 390px;

        border-radius: 50%;

        background:
            rgba(
                63,
                125,
                115,
                .07
            );
    }


    .producto-imagen::after {
        content: '';

        position: absolute;

        width: 230px;
        height: 230px;

        top: -60px;
        right: -60px;

        border-radius: 50%;

        background:
            rgba(
                214,
                168,
                95,
                .15
            );
    }


    .producto-imagen-icono {
        width: 280px;
        height: 280px;

        position: relative;

        z-index: 2;

        display: flex;

        align-items: center;

        justify-content: center;

        border-radius: 55px;

        background:
            rgba(
                255,
                255,
                255,
                .90
            );

        color:
            #3F7D73;

        font-size: 125px;

        box-shadow:
            0 30px 60px
            rgba(
                21,
                59,
                74,
                .15
            );

        transition:
            .3s ease;
    }


    .producto-imagen-icono:hover {
        transform:
            translateY(-10px)
            rotate(-2deg);

        box-shadow:
            0 35px 70px
            rgba(
                21,
                59,
                74,
                .19
            );
    }


    .etiqueta-producto {
        position: absolute;

        top: 25px;
        left: 25px;

        z-index: 4;

        padding:
            8px
            13px;

        border-radius: 999px;

        background:
            #D6A85F;

        color: white;

        font-size: 12px;

        font-weight: 700;
    }


    /*
    |--------------------------------------------------------------------------
    | INFORMACIÓN
    |--------------------------------------------------------------------------
    */

    .producto-datos {
        padding:
            48px
            45px;

        display: flex;

        flex-direction: column;

        justify-content: center;
    }


    .categoria {
        display: inline-flex;

        align-items: center;

        gap: 6px;

        width: fit-content;

        padding:
            6px
            11px;

        margin-bottom: 15px;

        border-radius: 999px;

        background:
            #EDF5F2;

        color:
            #3F7D73;

        font-size: 12px;

        font-weight: 700;
    }


    .nombre-producto {
        margin:
            0
            0
            12px;

        color:
            #153B4A;

        font-size: 39px;

        line-height: 1.10;

        font-weight: 800;
    }


    .marca-producto {
        margin-bottom: 28px;

        color:
            #6F7D83;

        font-size: 15px;
    }


    .marca-producto strong {
        color:
            #24333A;
    }


    /*
    |--------------------------------------------------------------------------
    | PRECIO
    |--------------------------------------------------------------------------
    */

    .precio-texto {
        color:
            #748188;

        font-size: 13px;
    }


    .precio-producto {
        margin:
            3px
            0
            26px;

        color:
            #153B4A;

        font-size: 40px;

        font-weight: 800;

        line-height: 1;
    }


    /*
    |--------------------------------------------------------------------------
    | DISPONIBILIDAD
    |--------------------------------------------------------------------------
    */

    .existencia {
        display: flex;

        align-items: center;

        gap: 13px;

        padding:
            15px
            17px;

        margin-bottom: 25px;

        border-radius: 15px;
    }


    .existencia-disponible {
        background:
            #EDF8F1;

        border:
            1px solid
            #CCE7D5;
    }


    .existencia-agotado {
        background:
            #FFF1F1;

        border:
            1px solid
            #F0D2D2;
    }


    .existencia-icono {
        width: 43px;
        height: 43px;

        flex-shrink: 0;

        display: flex;

        align-items: center;

        justify-content: center;

        border-radius: 50%;
    }


    .existencia-disponible
    .existencia-icono {
        background:
            #D7EEDE;

        color:
            #2E7D4A;
    }


    .existencia-agotado
    .existencia-icono {
        background:
            #F5DADA;

        color:
            #C04646;
    }


    .existencia-titulo {
        color:
            #24333A;

        font-size: 14px;

        font-weight: 800;
    }


    .existencia-texto {
        margin-top: 2px;

        color:
            #748188;

        font-size: 12px;
    }


    /*
    |--------------------------------------------------------------------------
    | CANTIDAD
    |--------------------------------------------------------------------------
    */

    .cantidad {
        margin-bottom: 27px;
    }


    .cantidad-label {
        margin-bottom: 10px;

        color:
            #526168;

        font-size: 14px;

        font-weight: 700;
    }


    .cantidad-controles {
        display: flex;

        align-items: center;

        gap: 14px;
    }


    .cantidad-boton {
        width: 44px;
        height: 44px;

        border: 0;

        border-radius: 50%;

        display: flex;

        align-items: center;

        justify-content: center;

        background:
            #EAF2EF;

        color:
            #153B4A;

        font-size: 21px;

        transition:
            .22s ease;
    }


    .cantidad-boton:hover {
        background:
            #DCE9E5;

        transform:
            translateY(-2px);
    }


    .cantidad-numero {
        min-width: 32px;

        text-align: center;

        color:
            #153B4A;

        font-size: 20px;

        font-weight: 800;
    }


    /*
    |--------------------------------------------------------------------------
    | BOTONES
    |--------------------------------------------------------------------------
    */

    .acciones {
        display: flex;

        flex-wrap: wrap;

        gap: 10px;
    }


    .btn-regresar {
        padding:
            12px
            18px;

        border-radius: 11px;

        display: inline-flex;

        align-items: center;

        gap: 8px;

        text-decoration: none;

        background:
            linear-gradient(
                135deg,
                #3F7D73,
                #55968A
            );

        color: white;

        font-weight: 700;

        transition: .23s;
    }


    .btn-regresar:hover {
        color: white;

        transform:
            translateY(-3px);

        box-shadow:
            0 8px 17px
            rgba(
                63,
                125,
                115,
                .23
            );
    }


    .btn-servicios {
        padding:
            12px
            18px;

        border:
            1px solid
            #D7E2DE;

        border-radius: 11px;

        display: inline-flex;

        align-items: center;

        gap: 8px;

        text-decoration: none;

        background: white;

        color:
            #153B4A;

        font-weight: 700;

        transition: .23s;
    }


    .btn-servicios:hover {
        color:
            #153B4A;

        background:
            #F4F7F6;

        transform:
            translateY(-3px);
    }


    /*
    |--------------------------------------------------------------------------
    | INFORMACIÓN INFERIOR
    |--------------------------------------------------------------------------
    */

    .producto-informacion {
        display: grid;

        grid-template-columns:
            repeat(
                3,
                1fr
            );

        gap: 10px;

        margin-top: 30px;

        padding-top: 22px;

        border-top:
            1px solid
            #E9EEEC;
    }


    .informacion-item {
        padding: 8px;

        text-align: center;
    }


    .informacion-item i {
        display: block;

        margin-bottom: 7px;

        color:
            #3F7D73;

        font-size: 21px;
    }


    .informacion-item strong {
        display: block;

        color:
            #33434A;

        font-size: 12px;
    }


    .informacion-item small {
        color:
            #7B888E;

        font-size: 10px;
    }


    /*
    |--------------------------------------------------------------------------
    | PRODUCTOS RELACIONADOS
    |--------------------------------------------------------------------------
    */

    .relacionados-titulo {
        margin-bottom: 18px;
    }


    .relacionados-titulo h2 {
        margin: 0;

        color:
            #153B4A;

        font-size: 25px;

        font-weight: 800;
    }


    .relacionados-titulo p {
        margin:
            5px
            0
            0;

        color:
            #748188;

        font-size: 14px;
    }


    .relacionado {
        height: 100%;

        display: block;

        overflow: hidden;

        border:
            1px solid
            #E1E7E5;

        border-radius: 19px;

        background: white;

        text-decoration: none;

        color: inherit;

        box-shadow:
            0 5px 16px
            rgba(
                21,
                59,
                74,
                .05
            );

        transition:
            .25s ease;
    }


    .relacionado:hover {
        color: inherit;

        transform:
            translateY(-7px);

        box-shadow:
            0 16px 32px
            rgba(
                21,
                59,
                74,
                .12
            );
    }


    .relacionado-visual {
        height: 120px;

        display: flex;

        align-items: center;

        justify-content: center;

        background:
            linear-gradient(
                135deg,
                #F7F0E3,
                #EDF5F2
            );

        color:
            #3F7D73;

        font-size: 46px;
    }


    .relacionado-contenido {
        padding: 17px;
    }


    .relacionado-categoria {
        color:
            #3F7D73;

        font-size: 11px;

        font-weight: 700;

        text-transform: uppercase;
    }


    .relacionado-nombre {
        min-height: 42px;

        margin:
            5px
            0
            10px;

        color:
            #24333A;

        font-weight: 700;
    }


    .relacionado-precio {
        color:
            #153B4A;

        font-size: 19px;

        font-weight: 800;
    }


    /*
    |--------------------------------------------------------------------------
    | RESPONSIVE
    |--------------------------------------------------------------------------
    */

    @media (
        max-width: 900px
    ) {

        .producto-detalle {
            grid-template-columns:
                1fr;
        }


        .producto-imagen {
            min-height: 390px;
        }

    }


    @media (
        max-width: 600px
    ) {

        .producto-datos {
            padding:
                30px
                23px;
        }


        .producto-imagen {
            min-height: 320px;
        }


        .producto-imagen-icono {
            width: 190px;
            height: 190px;

            font-size: 84px;
        }


        .nombre-producto {
            font-size: 29px;
        }


        .producto-informacion {
            grid-template-columns:
                1fr;
        }

    }

</style>

@endpush



@section('content')


<div class="ruta-producto">

    <a
        href="{{ route('cliente.inicio') }}"
    >
        Inicio
    </a>


    <i class="bi bi-chevron-right"></i>


    <a
        href="{{ route('cliente.productos') }}"
    >
        Productos
    </a>


    <i class="bi bi-chevron-right"></i>


    <span>
        {{ $producto->nombre_producto }}
    </span>

</div>



<section class="producto-detalle">


    <div class="producto-imagen">


        <div class="etiqueta-producto">

            Papelería JEHA

        </div>


        <div class="producto-imagen-icono">

            <i class="bi {{ $icono }}"></i>

        </div>

    </div>



    <div class="producto-datos">


        <div class="categoria">

            <i class="bi bi-tag"></i>

            {{ $producto->categoria }}

        </div>


        <h1 class="nombre-producto">

            {{ $producto->nombre_producto }}

        </h1>


        <div class="marca-producto">

            Marca:

            <strong>
                {{ $producto->marca }}
            </strong>

        </div>



        <div class="precio-texto">

            Precio

        </div>


        <div class="precio-producto">

            ${{
                number_format(
                    $producto->precio_venta,
                    2
                )
            }}

        </div>



        @if(
            $producto->disponibles > 0
        )


            <div
                class="existencia existencia-disponible"
            >


                <div class="existencia-icono">

                    <i class="bi bi-check-lg"></i>

                </div>


                <div>

                    <div class="existencia-titulo">

                        Producto disponible

                    </div>


                    <div class="existencia-texto">

                        Hay

                        <strong>
                            {{ $producto->disponibles }}
                        </strong>

                        unidades disponibles actualmente.

                    </div>

                </div>

            </div>


            <div class="cantidad">


                <div class="cantidad-label">

                    Cantidad

                </div>


                <div class="cantidad-controles">


                    <button
                        type="button"
                        class="cantidad-boton"
                        onclick="restarCantidad()"
                    >

                        <i class="bi bi-dash"></i>

                    </button>


                    <div
                        class="cantidad-numero"
                        id="cantidadProducto"
                    >

                        1

                    </div>


                    <button
                        type="button"
                        class="cantidad-boton"
                        onclick="sumarCantidad()"
                    >

                        <i class="bi bi-plus"></i>

                    </button>

                </div>

            </div>


        @else


            <div
                class="existencia existencia-agotado"
            >


                <div class="existencia-icono">

                    <i class="bi bi-x-lg"></i>

                </div>


                <div>

                    <div class="existencia-titulo">

                        Producto agotado

                    </div>


                    <div class="existencia-texto">

                        Actualmente no existen
                        unidades disponibles.

                    </div>

                </div>

            </div>


        @endif



        <div class="acciones">


            <a
                href="{{ route('cliente.productos') }}"
                class="btn-regresar"
            >

                <i class="bi bi-arrow-left"></i>

                Volver al catálogo

            </a>


            <a
                href="{{ route('cliente.servicios') }}"
                class="btn-servicios"
            >

                <i class="bi bi-scissors"></i>

                Ver servicios

            </a>

        </div>



        <div class="producto-informacion">


            <div class="informacion-item">

                <i class="bi bi-shop"></i>

                <strong>
                    Papelería JEHA
                </strong>

                <small>
                    Producto registrado
                </small>

            </div>


            <div class="informacion-item">

                <i class="bi bi-box-seam"></i>

                <strong>

                    {{
                        max(
                            0,
                            $producto->disponibles
                        )
                    }}

                    unidades

                </strong>

                <small>
                    Disponibilidad
                </small>

            </div>


            <div class="informacion-item">

                <i class="bi bi-bookmark"></i>

                <strong>
                    {{ $producto->marca }}
                </strong>

                <small>
                    Marca
                </small>

            </div>

        </div>

    </div>

</section>



@if(
    $relacionados->count() > 0
)


    <section>


        <div class="relacionados-titulo">

            <h2>
                También te puede interesar
            </h2>


            <p>
                Otros productos de la misma categoría.
            </p>

        </div>



        <div class="row g-4">


            @foreach(
                $relacionados
                as $relacionado
            )


                <div
                    class="col-sm-6 col-lg-3"
                >


                    <a
                        href="{{
                            route(
                                'cliente.producto.detalle',
                                $relacionado->id_producto
                            )
                        }}"
                        class="relacionado"
                    >


                        <div class="relacionado-visual">

                            <i class="bi bi-box-seam"></i>

                        </div>


                        <div class="relacionado-contenido">


                            <div class="relacionado-categoria">

                                {{
                                    $relacionado->categoria
                                }}

                            </div>


                            <div class="relacionado-nombre">

                                {{
                                    $relacionado
                                        ->nombre_producto
                                }}

                            </div>


                            <div class="relacionado-precio">

                                ${{
                                    number_format(
                                        $relacionado
                                            ->precio_venta,
                                        2
                                    )
                                }}

                            </div>

                        </div>

                    </a>

                </div>


            @endforeach

        </div>

    </section>


@endif


@endsection



@push('scripts')

<script>

    let cantidad = 1;

    const cantidadMaxima =
        {{ max(1, (int) $producto->disponibles) }};


    function actualizarCantidad()
    {
        const elemento =
            document.getElementById(
                'cantidadProducto'
            );

        if (elemento) {
            elemento.textContent =
                cantidad;
        }
    }


    function sumarCantidad()
    {
        if (
            cantidad
            < cantidadMaxima
        ) {
            cantidad++;

            actualizarCantidad();
        }
    }


    function restarCantidad()
    {
        if (
            cantidad
            > 1
        ) {
            cantidad--;

            actualizarCantidad();
        }
    }

</script>

@endpush