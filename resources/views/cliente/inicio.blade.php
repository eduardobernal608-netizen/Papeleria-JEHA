@extends('layouts.cliente')

@section('title', 'Inicio | Papelería JEHA')


@push('styles')

<style>

    /*
    |--------------------------------------------------------------------------
    | HERO PRINCIPAL
    |--------------------------------------------------------------------------
    */

    .inicio-hero {
        position: relative;
        overflow: hidden;

        min-height: 300px;

        border-radius: 28px;

        padding: 42px 44px;

        margin-bottom: 28px;

        display: flex;
        align-items: center;

        background:
            linear-gradient(
                135deg,
                #153B4A 0%,
                #285C5C 55%,
                #3F7D73 100%
            );

        color: white;

        box-shadow:
            0 16px 40px
            rgba(21, 59, 74, .16);
    }


    .inicio-hero::before {
        content: '';

        position: absolute;

        width: 330px;
        height: 330px;

        border-radius: 50%;

        right: -100px;
        top: -130px;

        background:
            rgba(255, 255, 255, .07);
    }


    .inicio-hero::after {
        content: '';

        position: absolute;

        width: 220px;
        height: 220px;

        border-radius: 50%;

        right: 100px;
        bottom: -160px;

        background:
            rgba(217, 164, 65, .14);
    }


    .hero-contenido {
        position: relative;

        z-index: 2;

        display: grid;

        grid-template-columns:
            1.5fr
            .8fr;

        align-items: center;

        gap: 35px;

        width: 100%;
    }


    .hero-etiqueta {
        display: inline-flex;

        align-items: center;

        gap: 7px;

        padding: 7px 12px;

        border-radius: 999px;

        background:
            rgba(255, 255, 255, .12);

        border:
            1px solid
            rgba(255, 255, 255, .14);

        margin-bottom: 14px;

        font-size: 13px;
    }


    .hero-titulo {
        margin: 0;

        font-size: 39px;

        font-weight: 800;

        line-height: 1.08;
    }


    .hero-texto {
        max-width: 650px;

        margin: 14px 0 24px;

        font-size: 16px;

        line-height: 1.6;

        color:
            rgba(255, 255, 255, .86);
    }


    .hero-botones {
        display: flex;

        flex-wrap: wrap;

        gap: 10px;
    }


    .btn-hero-principal {
        text-decoration: none;

        display: inline-flex;

        align-items: center;

        gap: 8px;

        padding: 12px 18px;

        border-radius: 11px;

        background: #D6A85F;

        color: white;

        font-weight: 700;

        transition: .25s ease;
    }


    .btn-hero-principal:hover {
        color: white;

        transform: translateY(-3px);

        background: #c6964d;

        box-shadow:
            0 10px 20px
            rgba(0, 0, 0, .14);
    }


    .btn-hero-secundario {
        text-decoration: none;

        display: inline-flex;

        align-items: center;

        gap: 8px;

        padding: 12px 18px;

        border-radius: 11px;

        border:
            1px solid
            rgba(255, 255, 255, .30);

        background:
            rgba(255, 255, 255, .08);

        color: white;

        font-weight: 700;

        transition: .25s ease;
    }


    .btn-hero-secundario:hover {
        color: white;

        transform: translateY(-3px);

        background:
            rgba(255, 255, 255, .15);
    }


    /*
    |--------------------------------------------------------------------------
    | ILUSTRACIÓN
    |--------------------------------------------------------------------------
    */

    .hero-ilustracion {
        display: flex;

        justify-content: center;

        align-items: center;
    }


    .papeleria-ilustracion {
        width: 230px;
        height: 210px;

        position: relative;

        display: flex;

        align-items: center;

        justify-content: center;
    }


    .ilustracion-centro {
        width: 120px;
        height: 120px;

        border-radius: 28px;

        display: flex;

        align-items: center;

        justify-content: center;

        background:
            rgba(255, 255, 255, .13);

        border:
            1px solid
            rgba(255, 255, 255, .18);

        color: white;

        font-size: 54px;

        backdrop-filter: blur(5px);
    }


    .item-flotante {
        position: absolute;

        width: 55px;
        height: 55px;

        border-radius: 16px;

        display: flex;

        align-items: center;

        justify-content: center;

        background: white;

        color: #3F7D73;

        font-size: 24px;

        box-shadow:
            0 10px 25px
            rgba(0, 0, 0, .14);

        animation:
            flotarObjeto
            3s
            ease-in-out
            infinite;
    }


    .item-1 {
        top: 5px;
        left: 10px;
    }


    .item-2 {
        top: 15px;
        right: 5px;

        animation-delay: .5s;
    }


    .item-3 {
        bottom: 5px;
        left: 0;

        animation-delay: 1s;
    }


    .item-4 {
        bottom: 0;
        right: 15px;

        animation-delay: 1.5s;
    }


    @keyframes flotarObjeto {

        0%,
        100% {
            transform: translateY(0);
        }

        50% {
            transform: translateY(-8px);
        }
    }


    /*
    |--------------------------------------------------------------------------
    | RESUMEN
    |--------------------------------------------------------------------------
    */

    .resumen-grid {
        display: grid;

        grid-template-columns:
            repeat(2, 1fr);

        gap: 18px;

        margin-bottom: 34px;
    }


    .resumen-item {
        background: white;

        border:
            1px solid
            #DFE7E4;

        border-radius: 20px;

        padding: 23px;

        display: flex;

        justify-content: space-between;

        align-items: center;

        box-shadow:
            0 6px 18px
            rgba(21, 59, 74, .06);

        transition:
            transform .28s ease,
            box-shadow .28s ease;
    }


    .resumen-item:hover {
        transform: translateY(-7px);

        box-shadow:
            0 16px 34px
            rgba(21, 59, 74, .12);
    }


    .resumen-etiqueta {
        color: #718087;

        font-size: 14px;

        margin-bottom: 6px;
    }


    .resumen-numero {
        color: #153B4A;

        font-size: 34px;

        font-weight: 800;

        line-height: 1;
    }


    .resumen-descripcion {
        margin-top: 6px;

        color: #8A959A;

        font-size: 12px;
    }


    .resumen-icono {
        width: 58px;
        height: 58px;

        border-radius: 18px;

        display: flex;

        align-items: center;

        justify-content: center;

        background:
            linear-gradient(
                135deg,
                #EEF6F3,
                #F7EFE1
            );

        color: #3F7D73;

        font-size: 25px;
    }


    /*
    |--------------------------------------------------------------------------
    | CABECERA DE SECCIONES
    |--------------------------------------------------------------------------
    */

    .seccion-cabecera {
        margin-bottom: 18px;

        display: flex;

        align-items: center;

        justify-content: space-between;

        gap: 15px;
    }


    .seccion-titulo {
        margin: 0;

        color: #153B4A;

        font-size: 25px;

        font-weight: 800;
    }


    .seccion-descripcion {
        margin: 4px 0 0;

        color: #718087;

        font-size: 14px;
    }


    /*
    |--------------------------------------------------------------------------
    | BOTONES DE SECCIÓN
    |--------------------------------------------------------------------------
    */

    .btn-seccion {
        min-width: 155px;

        display: inline-flex;

        align-items: center;

        justify-content: center;

        gap: 8px;

        padding: 11px 16px;

        border-radius: 12px;

        text-decoration: none;

        font-size: 13px;

        font-weight: 700;

        transition:
            transform .25s ease,
            box-shadow .25s ease,
            background .25s ease;
    }


    .btn-seccion i {
        transition:
            transform .25s ease;
    }


    .btn-catalogo {
        background:
            linear-gradient(
                135deg,
                #3F7D73,
                #56988B
            );

        color: white;

        border:
            1px solid
            #3F7D73;

        box-shadow:
            0 6px 15px
            rgba(63, 125, 115, .20);
    }


    .btn-catalogo:hover {
        color: white;

        transform:
            translateY(-3px);

        background:
            linear-gradient(
                135deg,
                #32665D,
                #45877B
            );

        box-shadow:
            0 11px 23px
            rgba(63, 125, 115, .29);
    }


    .btn-catalogo:hover
    .flecha {
        transform:
            translateX(4px);
    }


    .btn-ver-servicios {
        background:
            linear-gradient(
                135deg,
                #D6A85F,
                #C78C38
            );

        color: white;

        border:
            1px solid
            #D6A85F;

        box-shadow:
            0 6px 15px
            rgba(214, 168, 95, .23);
    }


    .btn-ver-servicios:hover {
        color: white;

        transform:
            translateY(-3px);

        background:
            linear-gradient(
                135deg,
                #C6974D,
                #B97C2E
            );

        box-shadow:
            0 11px 23px
            rgba(214, 168, 95, .31);
    }


    .btn-ver-servicios:hover
    .flecha {
        transform:
            translateX(4px);
    }


    /*
    |--------------------------------------------------------------------------
    | PRODUCTOS
    |--------------------------------------------------------------------------
    */

    .producto-inicio {
        height: 100%;

        background: white;

        border:
            1px solid
            #E1E7E5;

        border-radius: 20px;

        overflow: hidden;

        box-shadow:
            0 5px 16px
            rgba(21, 59, 74, .05);

        transition:
            transform .28s,
            box-shadow .28s;
    }


    .producto-inicio:hover {
        transform:
            translateY(-8px);

        box-shadow:
            0 16px 34px
            rgba(21, 59, 74, .12);
    }


    .producto-visual {
        min-height: 125px;

        padding: 20px;

        position: relative;

        display: flex;

        align-items: center;

        justify-content: center;

        background:
            linear-gradient(
                135deg,
                #EEF6F3,
                #F8F3E9
            );
    }


    .producto-icono {
        width: 67px;
        height: 67px;

        border-radius: 20px;

        background: white;

        display: flex;

        align-items: center;

        justify-content: center;

        color: #3F7D73;

        font-size: 30px;

        box-shadow:
            0 8px 18px
            rgba(21, 59, 74, .09);

        transition:
            transform .25s;
    }


    .producto-inicio:hover
    .producto-icono {
        transform:
            translateY(-4px)
            rotate(-3deg);
    }


    .disponible {
        position: absolute;

        top: 12px;
        right: 12px;

        background: #3F7D73;

        color: white;

        border-radius: 999px;

        padding: 5px 9px;

        font-size: 11px;

        font-weight: 700;
    }


    .producto-info {
        padding: 19px;
    }


    .categoria {
        color: #3F7D73;

        font-size: 12px;

        font-weight: 700;

        text-transform: uppercase;

        margin-bottom: 5px;
    }


    .producto-nombre {
        color: #24333A;

        font-size: 17px;

        font-weight: 800;

        line-height: 1.25;

        min-height: 43px;
    }


    .producto-marca {
        color: #748188;

        margin-top: 7px;

        font-size: 13px;
    }


    .producto-pie {
        margin-top: 16px;

        padding-top: 14px;

        border-top:
            1px solid
            #EEF1F0;

        display: flex;

        justify-content: space-between;

        align-items: center;
    }


    .precio {
        color: #153B4A;

        font-size: 21px;

        font-weight: 800;
    }


    /*
    |--------------------------------------------------------------------------
    | SERVICIOS
    |--------------------------------------------------------------------------
    */

    .servicio-inicio {
        height: 100%;

        background: white;

        border:
            1px solid
            #E1E7E5;

        border-radius: 20px;

        padding: 22px;

        box-shadow:
            0 5px 16px
            rgba(21, 59, 74, .05);

        transition:
            transform .28s,
            box-shadow .28s;
    }


    .servicio-inicio:hover {
        transform:
            translateY(-8px);

        box-shadow:
            0 16px 34px
            rgba(21, 59, 74, .12);
    }


    .servicio-icono {
        width: 58px;
        height: 58px;

        border-radius: 18px;

        display: flex;

        align-items: center;

        justify-content: center;

        margin-bottom: 17px;

        background:
            linear-gradient(
                135deg,
                #F8EFD9,
                #EEF6F3
            );

        color: #3F7D73;

        font-size: 26px;

        transition:
            transform .25s;
    }


    .servicio-inicio:hover
    .servicio-icono {
        transform:
            translateY(-4px)
            rotate(4deg);
    }


    .servicio-titulo {
        color: #24333A;

        font-size: 16px;

        font-weight: 800;

        min-height: 40px;
    }


    .servicio-precio {
        margin-top: 13px;

        color: #153B4A;

        font-size: 21px;

        font-weight: 800;
    }


    /*
    |--------------------------------------------------------------------------
    | BANDA FINAL
    |--------------------------------------------------------------------------
    */

    .banda-papeleria {
        margin-top: 35px;

        border-radius: 22px;

        padding: 26px 30px;

        background:
            linear-gradient(
                135deg,
                #F7F0E3,
                #EDF5F2
            );

        border:
            1px solid
            #E7DCC7;

        display: flex;

        align-items: center;

        justify-content: space-between;

        gap: 20px;
    }


    .banda-iconos {
        display: flex;

        gap: 10px;
    }


    .banda-icono {
        width: 45px;
        height: 45px;

        border-radius: 13px;

        display: flex;

        align-items: center;

        justify-content: center;

        background: white;

        color: #3F7D73;

        font-size: 20px;

        box-shadow:
            0 5px 12px
            rgba(21, 59, 74, .08);

        transition:
            transform .25s ease;
    }


    .banda-icono:hover {
        transform:
            translateY(-5px)
            rotate(-4deg);
    }


    /*
    |--------------------------------------------------------------------------
    | RESPONSIVE
    |--------------------------------------------------------------------------
    */

    @media (
        max-width: 900px
    ) {

        .hero-contenido {
            grid-template-columns: 1fr;
        }


        .hero-ilustracion {
            display: none;
        }


        .resumen-grid {
            grid-template-columns: 1fr;
        }
    }


    @media (
        max-width: 650px
    ) {

        .inicio-hero {
            padding: 28px 23px;
        }


        .hero-titulo {
            font-size: 29px;
        }


        .seccion-cabecera {
            align-items: flex-start;

            flex-direction: column;
        }


        .btn-seccion {
            width: 100%;
        }


        .banda-papeleria {
            display: block;
        }


        .banda-iconos {
            margin-top: 18px;
        }
    }

</style>

@endpush



@section('content')


<section class="inicio-hero">


    <div class="hero-contenido">


        <div>


            <div class="hero-etiqueta">

                <i class="bi bi-stars"></i>

                Tu papelería en un solo lugar

            </div>


            <h1 class="hero-titulo">

                Hola,
                {{ $cliente->nombre }}

            </h1>


            <p class="hero-texto">

                Encuentra útiles escolares,
                artículos de oficina,
                productos de organización
                y servicios de papelería
                de forma rápida y sencilla.

            </p>


            <div class="hero-botones">


                <a
                    href="{{ route('cliente.productos') }}"
                    class="btn-hero-principal"
                >

                    <i class="bi bi-bag"></i>

                    Explorar productos

                </a>


                <a
                    href="{{ route('cliente.servicios') }}"
                    class="btn-hero-secundario"
                >

                    <i class="bi bi-scissors"></i>

                    Ver servicios

                </a>

            </div>

        </div>



        <div class="hero-ilustracion">


            <div class="papeleria-ilustracion">


                <div class="ilustracion-centro">

                    <i class="bi bi-shop"></i>

                </div>


                <div class="item-flotante item-1">

                    <i class="bi bi-journal"></i>

                </div>


                <div class="item-flotante item-2">

                    <i class="bi bi-scissors"></i>

                </div>


                <div class="item-flotante item-3">

                    <i class="bi bi-pencil"></i>

                </div>


                <div class="item-flotante item-4">

                    <i class="bi bi-printer"></i>

                </div>

            </div>

        </div>

    </div>

</section>



<div class="resumen-grid">


    <div class="resumen-item">


        <div>

            <div class="resumen-etiqueta">

                Productos disponibles

            </div>


            <div class="resumen-numero">

                {{
                    number_format(
                        $cantidadProductos
                    )
                }}

            </div>


            <div class="resumen-descripcion">

                Productos con existencias

            </div>

        </div>


        <div class="resumen-icono">

            <i class="bi bi-box-seam"></i>

        </div>

    </div>



    <div class="resumen-item">


        <div>

            <div class="resumen-etiqueta">

                Servicios disponibles

            </div>


            <div class="resumen-numero">

                {{
                    number_format(
                        $cantidadServicios
                    )
                }}

            </div>


            <div class="resumen-descripcion">

                Servicios que puedes consultar

            </div>

        </div>


        <div class="resumen-icono">

            <i class="bi bi-scissors"></i>

        </div>

    </div>

</div>



<div class="seccion-cabecera">


    <div>

        <h2 class="seccion-titulo">

            Productos destacados

        </h2>


        <p class="seccion-descripcion">

            Algunos artículos disponibles
            actualmente en la papelería.

        </p>

    </div>


    <a
        href="{{ route('cliente.productos') }}"
        class="btn-seccion btn-catalogo"
    >

        <i class="bi bi-bag"></i>

        Ver catálogo

        <i class="bi bi-arrow-right flecha"></i>

    </a>

</div>



<div class="row g-4 mb-5">


    @forelse(
        $productos
        as $producto
    )


        @php

            $textoProducto =
                strtolower(
                    ($producto->nombre_producto ?? '')
                    . ' '
                    . ($producto->categoria ?? '')
                );


            if (
                str_contains(
                    $textoProducto,
                    'tijera'
                )
            ) {

                $icono =
                    'bi-scissors';

            } elseif (
                str_contains(
                    $textoProducto,
                    'cuaderno'
                )
                ||
                str_contains(
                    $textoProducto,
                    'libreta'
                )
            ) {

                $icono =
                    'bi-journal-bookmark';

            } elseif (
                str_contains(
                    $textoProducto,
                    'lapiz'
                )
                ||
                str_contains(
                    $textoProducto,
                    'lápiz'
                )
                ||
                str_contains(
                    $textoProducto,
                    'pluma'
                )
                ||
                str_contains(
                    $textoProducto,
                    'boligrafo'
                )
                ||
                str_contains(
                    $textoProducto,
                    'bolígrafo'
                )
            ) {

                $icono =
                    'bi-pencil';

            } elseif (
                str_contains(
                    $textoProducto,
                    'color'
                )
                ||
                str_contains(
                    $textoProducto,
                    'marcador'
                )
                ||
                str_contains(
                    $textoProducto,
                    'plumon'
                )
                ||
                str_contains(
                    $textoProducto,
                    'plumón'
                )
            ) {

                $icono =
                    'bi-palette';

            } elseif (
                str_contains(
                    $textoProducto,
                    'usb'
                )
                ||
                str_contains(
                    $textoProducto,
                    'memoria'
                )
            ) {

                $icono =
                    'bi-usb-drive';

            } elseif (
                str_contains(
                    $textoProducto,
                    'carpeta'
                )
            ) {

                $icono =
                    'bi-folder2-open';

            } elseif (
                str_contains(
                    $textoProducto,
                    'papel'
                )
                ||
                str_contains(
                    $textoProducto,
                    'hoja'
                )
            ) {

                $icono =
                    'bi-file-earmark-text';

            } else {

                $icono =
                    'bi-box-seam';
            }

        @endphp



        <div
            class="col-sm-6 col-lg-4"
        >


            <article class="producto-inicio">


                <div class="producto-visual">


                    <span class="disponible">

                        {{
                            $producto->disponibles
                        }}

                        disponibles

                    </span>


                    <div class="producto-icono">

                        <i class="bi {{ $icono }}"></i>

                    </div>

                </div>



                <div class="producto-info">


                    <div class="categoria">

                        {{ $producto->categoria }}

                    </div>


                    <div class="producto-nombre">

                        {{
                            $producto
                                ->nombre_producto
                        }}

                    </div>


                    <div class="producto-marca">

                        <i class="bi bi-bookmark me-1"></i>

                        Marca:
                        {{ $producto->marca }}

                    </div>


                    <div class="producto-pie">


                        <div class="precio">

                            ${{
                                number_format(
                                    $producto->precio_venta,
                                    2
                                )
                            }}

                        </div>


                        <a
                            href="{{
                                route(
                                    'cliente.producto.detalle',
                                    $producto->id_producto
                                )
                            }}"
                            class="text-decoration-none"
                            style="
                                color:#3F7D73;
                                font-weight:700;
                                font-size:13px;
                            "
                        >

                            Detalles

                            <i class="bi bi-arrow-right"></i>

                        </a>

                    </div>

                </div>

            </article>

        </div>


    @empty


        <div class="col-12">

            <div
                class="cliente-card p-5 text-center"
            >

                <i
                    class="bi bi-box fs-1 text-secondary"
                ></i>


                <h5 class="mt-3">

                    No hay productos disponibles

                </h5>

            </div>

        </div>


    @endforelse

</div>



<div class="seccion-cabecera">


    <div>

        <h2 class="seccion-titulo">

            Servicios de papelería

        </h2>


        <p class="seccion-descripcion">

            Consulta algunos de los servicios
            disponibles.

        </p>

    </div>


    <a
        href="{{ route('cliente.servicios') }}"
        class="btn-seccion btn-ver-servicios"
    >

        <i class="bi bi-scissors"></i>

        Ver servicios

        <i class="bi bi-arrow-right flecha"></i>

    </a>

</div>



<div class="row g-4">


    @forelse(
        $servicios
        as $servicio
    )


        @php

            $nombreServicio =
                strtolower(
                    $servicio->nombre ?? ''
                );


            if (
                str_contains(
                    $nombreServicio,
                    'corte'
                )
            ) {

                $iconoServicio =
                    'bi-scissors';

            } elseif (
                str_contains(
                    $nombreServicio,
                    'impres'
                )
            ) {

                $iconoServicio =
                    'bi-printer';

            } elseif (
                str_contains(
                    $nombreServicio,
                    'captura'
                )
            ) {

                $iconoServicio =
                    'bi-keyboard';

            } elseif (
                str_contains(
                    $nombreServicio,
                    'document'
                )
            ) {

                $iconoServicio =
                    'bi-file-earmark-text';

            } elseif (
                str_contains(
                    $nombreServicio,
                    'etiqueta'
                )
            ) {

                $iconoServicio =
                    'bi-tag';

            } elseif (
                str_contains(
                    $nombreServicio,
                    'dise'
                )
            ) {

                $iconoServicio =
                    'bi-vector-pen';

            } else {

                $iconoServicio =
                    'bi-tools';
            }

        @endphp



        <div
            class="col-sm-6 col-lg-3"
        >


            <article class="servicio-inicio">


                <div class="servicio-icono">

                    <i
                        class="bi {{ $iconoServicio }}"
                    ></i>

                </div>


                <div class="servicio-titulo">

                    {{ $servicio->nombre }}

                </div>


                <div class="servicio-precio">

                    ${{
                        number_format(
                            $servicio->precio,
                            2
                        )
                    }}

                </div>

            </article>

        </div>


    @empty


        <div class="col-12">

            <div
                class="cliente-card p-5 text-center"
            >

                No hay servicios disponibles.

            </div>

        </div>


    @endforelse

</div>



<div class="banda-papeleria">


    <div>

        <h4 class="mb-2 fw-bold">

            Todo para tus trabajos y tareas

        </h4>


        <p class="text-secondary mb-0">

            Papelería JEHA reúne productos
            escolares, artículos de oficina
            y servicios en un solo lugar.

        </p>

    </div>



    <div class="banda-iconos">


        <div class="banda-icono">

            <i class="bi bi-pencil"></i>

        </div>


        <div class="banda-icono">

            <i class="bi bi-journal"></i>

        </div>


        <div class="banda-icono">

            <i class="bi bi-scissors"></i>

        </div>


        <div class="banda-icono">

            <i class="bi bi-printer"></i>

        </div>

    </div>

</div>


@endsection