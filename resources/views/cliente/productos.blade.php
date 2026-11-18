@extends('layouts.cliente')

@section(
    'title',
    'Productos | Papelería JEHA'
)


@push('styles')

<style>

    /*
    |--------------------------------------------------------------------------
    | BANNER
    |--------------------------------------------------------------------------
    */

    .catalogo-banner {
        position: relative;

        overflow: hidden;

        padding: 35px;

        margin-bottom: 25px;

        border-radius: 24px;

        background:
            linear-gradient(
                135deg,
                #153B4A,
                #285C5C 55%,
                #3F7D73
            );

        color: white;

        box-shadow:
            0 14px 34px
            rgba(
                21,
                59,
                74,
                .15
            );
    }


    .catalogo-banner::before {
        content: '';

        position: absolute;

        width: 230px;
        height: 230px;

        right: -70px;
        top: -90px;

        border-radius: 50%;

        background:
            rgba(
                255,
                255,
                255,
                .07
            );
    }


    .catalogo-banner::after {
        content: '';

        position: absolute;

        width: 150px;
        height: 150px;

        right: 120px;
        bottom: -100px;

        border-radius: 50%;

        background:
            rgba(
                214,
                168,
                95,
                .13
            );
    }


    .catalogo-etiqueta {
        position: relative;

        z-index: 2;

        display: inline-flex;

        align-items: center;

        gap: 6px;

        padding:
            6px
            11px;

        border-radius: 999px;

        background:
            rgba(
                255,
                255,
                255,
                .12
            );

        font-size: 12px;

        margin-bottom: 10px;
    }


    .catalogo-banner h1 {
        position: relative;

        z-index: 2;

        margin: 0;

        font-size: 35px;

        font-weight: 800;
    }


    .catalogo-banner p {
        position: relative;

        z-index: 2;

        max-width: 680px;

        margin:
            10px
            0
            0;

        color:
            rgba(
                255,
                255,
                255,
                .85
            );
    }


    /*
    |--------------------------------------------------------------------------
    | BUSCADOR
    |--------------------------------------------------------------------------
    */

    .buscador-contenedor {
        background: white;

        border:
            1px solid
            #E0E7E4;

        border-radius: 18px;

        padding: 20px;

        margin-bottom: 28px;

        box-shadow:
            0 6px 18px
            rgba(
                21,
                59,
                74,
                .05
            );
    }


    .buscador {
        display: flex;

        align-items: center;

        overflow: hidden;

        border:
            1px solid
            #DCE4E1;

        border-radius: 13px;

        background:
            #F9FBFA;

        transition:
            border-color .2s,
            box-shadow .2s;
    }


    .buscador:focus-within {
        border-color:
            #3F7D73;

        box-shadow:
            0 0 0 3px
            rgba(
                63,
                125,
                115,
                .10
            );
    }


    .buscador-icono {
        width: 55px;

        text-align: center;

        color:
            #3F7D73;

        font-size: 18px;
    }


    .buscador input {
        flex: 1;

        min-width: 0;

        padding:
            14px
            4px;

        border: 0;

        outline: none;

        background:
            transparent;

        font-size: 15px;
    }


    .btn-buscar {
        margin: 5px;

        border: 0;

        border-radius: 9px;

        padding:
            10px
            19px;

        background:
            linear-gradient(
                135deg,
                #3F7D73,
                #55968A
            );

        color: white;

        font-weight: 700;

        transition: .2s;
    }


    .btn-buscar:hover {
        transform:
            translateY(-1px);

        box-shadow:
            0 5px 13px
            rgba(
                63,
                125,
                115,
                .20
            );
    }


    .btn-limpiar {
        display: flex;

        align-items: center;

        justify-content: center;

        width: 38px;
        height: 38px;

        margin-right: 3px;

        border-radius: 8px;

        text-decoration: none;

        color:
            #748087;

        transition: .2s;
    }


    .btn-limpiar:hover {
        color:
            #C04C4C;

        background:
            #FFF0F0;
    }


    /*
    |--------------------------------------------------------------------------
    | ENCABEZADO DEL CATÁLOGO
    |--------------------------------------------------------------------------
    */

    .catalogo-header {
        display: flex;

        align-items: center;

        justify-content:
            space-between;

        gap: 15px;

        margin-bottom: 17px;
    }


    .catalogo-header h2 {
        margin: 0;

        color:
            #153B4A;

        font-size: 25px;

        font-weight: 800;
    }


    .catalogo-header p {
        margin:
            4px
            0
            0;

        color:
            #748087;

        font-size: 13px;
    }


    .catalogo-controles {
        display: flex;

        align-items: center;

        gap: 9px;
    }


    .contador {
        display: inline-flex;

        align-items: center;

        gap: 6px;

        padding:
            8px
            13px;

        margin-right: 4px;

        border-radius: 999px;

        background:
            #EAF3F0;

        color:
            #3F7D73;

        font-size: 13px;

        font-weight: 700;
    }


    /*
    |--------------------------------------------------------------------------
    | BOTONES SLIDER
    |--------------------------------------------------------------------------
    */

    .slider-btn {
        width: 43px;
        height: 43px;

        border: 0;

        border-radius: 50%;

        display: flex;

        align-items: center;

        justify-content: center;

        background: white;

        color:
            #153B4A;

        font-size: 18px;

        box-shadow:
            0 5px 14px
            rgba(
                21,
                59,
                74,
                .12
            );

        transition:
            transform .22s,
            background .22s,
            color .22s,
            box-shadow .22s;
    }


    .slider-btn:hover {
        transform:
            translateY(-3px);

        background:
            #3F7D73;

        color: white;

        box-shadow:
            0 9px 19px
            rgba(
                63,
                125,
                115,
                .24
            );
    }


    /*
    |--------------------------------------------------------------------------
    | SLIDER
    |--------------------------------------------------------------------------
    */

    .slider-wrapper {
        position: relative;

        overflow: hidden;

        margin:
            0
            -8px;

        padding:
            8px;
    }


    .productos-slider {
        display: flex;

        gap: 20px;

        overflow-x: auto;

        scroll-behavior: smooth;

        scroll-snap-type:
            x mandatory;

        padding:
            5px
            3px
            22px;

        cursor: grab;

        overscroll-behavior-inline:
            contain;

        scrollbar-width: none;
    }


    .productos-slider::-webkit-scrollbar {
        display: none;
    }


    .productos-slider.arrastrando {
        cursor: grabbing;

        scroll-behavior: auto;

        user-select: none;
    }


    .producto-slide {
        flex:
            0
            0
            calc(
                25% - 15px
            );

        min-width: 260px;

        scroll-snap-align: start;
    }


    /*
    |--------------------------------------------------------------------------
    | TARJETA PRODUCTO
    |--------------------------------------------------------------------------
    */

    .producto-card {
        height: 100%;

        background: white;

        border:
            1px solid
            #E1E7E5;

        border-radius: 21px;

        overflow: hidden;

        box-shadow:
            0 6px 17px
            rgba(
                21,
                59,
                74,
                .06
            );

        transition:
            transform .28s ease,
            box-shadow .28s ease,
            border-color .28s ease;
    }


    .producto-card:hover {
        transform:
            translateY(-8px);

        border-color:
            #C9DCD5;

        box-shadow:
            0 18px 36px
            rgba(
                21,
                59,
                74,
                .13
            );
    }


    /*
    |--------------------------------------------------------------------------
    | VISUAL
    |--------------------------------------------------------------------------
    */

    .producto-visual {
        min-height: 155px;

        position: relative;

        display: flex;

        align-items: center;

        justify-content: center;

        background:
            linear-gradient(
                135deg,
                #F7F0E3,
                #EDF5F2
            );
    }


    .producto-visual::before {
        content: '';

        position: absolute;

        width: 100px;
        height: 100px;

        border-radius: 50%;

        background:
            rgba(
                63,
                125,
                115,
                .05
            );
    }


    .producto-icono {
        width: 82px;
        height: 82px;

        position: relative;

        z-index: 2;

        border-radius: 24px;

        display: flex;

        align-items: center;

        justify-content: center;

        background: white;

        color:
            #3F7D73;

        font-size: 36px;

        box-shadow:
            0 9px 22px
            rgba(
                21,
                59,
                74,
                .10
            );

        transition:
            transform .25s;
    }


    .producto-card:hover
    .producto-icono {
        transform:
            translateY(-6px)
            rotate(-3deg);
    }


    .disponible {
        position: absolute;

        z-index: 4;

        top: 13px;
        right: 13px;

        padding:
            6px
            10px;

        border-radius: 999px;

        background:
            #3F7D73;

        color: white;

        font-size: 11px;

        font-weight: 700;
    }


    .agotado {
        background:
            #C94C4C;
    }


    /*
    |--------------------------------------------------------------------------
    | INFORMACIÓN
    |--------------------------------------------------------------------------
    */

    .producto-info {
        padding: 20px;
    }


    .categoria {
        display: inline-flex;

        align-items: center;

        gap: 5px;

        padding:
            5px
            9px;

        margin-bottom: 9px;

        border-radius: 7px;

        background:
            #EFF4F2;

        color:
            #3F7D73;

        font-size: 11px;

        font-weight: 700;
    }


    .producto-nombre {
        min-height: 47px;

        color:
            #24333A;

        font-size: 18px;

        line-height: 1.25;

        font-weight: 800;
    }


    .marca-producto {
        margin-top: 8px;

        color:
            #748087;

        font-size: 13px;
    }


    .producto-separador {
        height: 1px;

        margin:
            17px
            0;

        background:
            #EDF1EF;
    }


    .producto-footer {
        display: flex;

        justify-content:
            space-between;

        align-items: center;

        gap: 10px;
    }


    .producto-precio {
        color:
            #153B4A;

        font-size: 24px;

        font-weight: 800;
    }


    .btn-detalle {
        padding:
            9px
            12px;

        border-radius: 10px;

        display: inline-flex;

        align-items: center;

        gap: 5px;

        background:
            #3F7D73;

        color: white;

        text-decoration: none;

        font-size: 12px;

        font-weight: 700;

        transition: .22s;
    }


    .btn-detalle:hover {
        color: white;

        background:
            #32665D;

        transform:
            translateY(-2px);
    }


    /*
    |--------------------------------------------------------------------------
    | INDICADOR DE DESLIZAMIENTO
    |--------------------------------------------------------------------------
    */

    .deslizar-ayuda {
        margin-top: 8px;

        text-align: center;

        color:
            #8A969B;

        font-size: 12px;
    }


    .deslizar-ayuda i {
        color:
            #3F7D73;
    }


    /*
    |--------------------------------------------------------------------------
    | VACÍO
    |--------------------------------------------------------------------------
    */

    .sin-resultados {
        width: 100%;

        padding:
            55px
            20px;

        text-align: center;

        background: white;

        border:
            1px solid
            #E1E7E5;

        border-radius: 20px;
    }


    .sin-resultados i {
        display: block;

        margin-bottom: 12px;

        color:
            #3F7D73;

        font-size: 42px;
    }


    /*
    |--------------------------------------------------------------------------
    | RESPONSIVE
    |--------------------------------------------------------------------------
    */

    @media (
        max-width: 1100px
    ) {

        .producto-slide {
            flex-basis:
                calc(
                    33.333% - 14px
                );
        }

    }


    @media (
        max-width: 800px
    ) {

        .producto-slide {
            flex-basis:
                calc(
                    50% - 10px
                );
        }


        .catalogo-header {
            align-items:
                flex-start;
        }


        .contador {
            display: none;
        }

    }


    @media (
        max-width: 560px
    ) {

        .catalogo-banner {
            padding:
                27px
                22px;
        }


        .catalogo-banner h1 {
            font-size: 29px;
        }


        .producto-slide {
            flex-basis: 88%;

            min-width: 88%;
        }


        .catalogo-header {
            display: block;
        }


        .catalogo-controles {
            margin-top: 13px;
        }


        .buscador {
            flex-wrap: wrap;
        }


        .buscador-icono {
            width: 45px;
        }


        .btn-buscar {
            width: 100%;

            margin:
                5px
                5px
                5px;
        }

    }

</style>

@endpush



@section('content')


<section class="catalogo-banner">


    <div class="catalogo-etiqueta">

        <i class="bi bi-stars"></i>

        Catálogo Papelería JEHA

    </div>


    <h1>
        Productos
    </h1>


    <p>

        Encuentra artículos escolares,
        materiales para oficina,
        productos de organización
        y mucho más.

    </p>

</section>



<section class="buscador-contenedor">


    <form
        method="GET"
        action="{{ route('cliente.productos') }}"
    >


        <div class="buscador">


            <div class="buscador-icono">

                <i class="bi bi-search"></i>

            </div>


            <input
                type="text"
                name="buscar"
                value="{{ $buscar }}"
                placeholder="Buscar producto, marca o categoría..."
                autocomplete="off"
            >


            @if($buscar !== '')


                <a
                    href="{{ route('cliente.productos') }}"
                    class="btn-limpiar"
                    title="Limpiar búsqueda"
                >

                    <i class="bi bi-x-lg"></i>

                </a>


            @endif


            <button
                type="submit"
                class="btn-buscar"
            >

                <i class="bi bi-search me-1"></i>

                Buscar

            </button>

        </div>

    </form>

</section>



<section>


    <div class="catalogo-header">


        <div>


            <h2>

                @if($buscar !== '')

                    Resultados

                @else

                    Nuestro catálogo

                @endif

            </h2>


            <p>

                Desliza para conocer
                todos nuestros productos.

            </p>

        </div>



        <div class="catalogo-controles">


            <div class="contador">

                <i class="bi bi-box-seam"></i>

                {{ $productos->count() }}

                productos

            </div>


            @if(
                $productos->count() > 1
            )


                <button
                    type="button"
                    class="slider-btn"
                    id="sliderAnterior"
                    title="Productos anteriores"
                >

                    <i class="bi bi-chevron-left"></i>

                </button>


                <button
                    type="button"
                    class="slider-btn"
                    id="sliderSiguiente"
                    title="Productos siguientes"
                >

                    <i class="bi bi-chevron-right"></i>

                </button>


            @endif

        </div>

    </div>



    @if(
        $productos->count() > 0
    )


        <div class="slider-wrapper">


            <div
                class="productos-slider"
                id="productosSlider"
            >


                @foreach(
                    $productos
                    as $producto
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
                            ||
                            str_contains(
                                $texto,
                                'archivo'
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
                            ||
                            str_contains(
                                $texto,
                                'adhesivo'
                            )
                        ) {

                            $icono =
                                'bi-droplet';

                        } else {

                            $icono =
                                'bi-box-seam';
                        }

                    @endphp



                    <div class="producto-slide">


                        <article class="producto-card">


                            <div class="producto-visual">


                                <div class="producto-icono">

                                    <i
                                        class="bi {{ $icono }}"
                                    ></i>

                                </div>


                                @if(
                                    $producto->disponibles
                                    > 0
                                )


                                    <div class="disponible">

                                        {{
                                            $producto->disponibles
                                        }}

                                        disponibles

                                    </div>


                                @else


                                    <div
                                        class="disponible agotado"
                                    >

                                        Agotado

                                    </div>


                                @endif

                            </div>



                            <div class="producto-info">


                                <div class="categoria">

                                    <i class="bi bi-tag"></i>

                                    {{
                                        $producto->categoria
                                    }}

                                </div>


                                <div class="producto-nombre">

                                    {{
                                        $producto
                                            ->nombre_producto
                                    }}

                                </div>


                                <div class="marca-producto">

                                    <i
                                        class="bi bi-bookmark me-1"
                                    ></i>

                                    {{
                                        $producto->marca
                                    }}

                                </div>


                                <div class="producto-separador"></div>


                                <div class="producto-footer">


                                    <div class="producto-precio">

                                        ${{
                                            number_format(
                                                $producto
                                                    ->precio_venta,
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
                                        class="btn-detalle"
                                    >

                                        <i class="bi bi-eye"></i>

                                        Detalles

                                    </a>

                                </div>

                            </div>

                        </article>

                    </div>


                @endforeach

            </div>

        </div>



        <div class="deslizar-ayuda">

            <i class="bi bi-arrows"></i>

            Puedes deslizar los productos
            hacia los lados.

        </div>


    @else


        <div class="sin-resultados">


            <i class="bi bi-search"></i>


            <h4>
                No encontramos productos
            </h4>


            <p class="text-secondary mb-3">

                Intenta realizar otra búsqueda.

            </p>


            <a
                href="{{ route('cliente.productos') }}"
                class="btn btn-outline-secondary"
            >

                Ver todos

            </a>

        </div>


    @endif

</section>


@endsection



@push('scripts')

<script>

    document.addEventListener(
        'DOMContentLoaded',
        function ()
        {
            const slider =
                document.getElementById(
                    'productosSlider'
                );


            const botonAnterior =
                document.getElementById(
                    'sliderAnterior'
                );


            const botonSiguiente =
                document.getElementById(
                    'sliderSiguiente'
                );


            if (!slider) {
                return;
            }


            /*
            |--------------------------------------------------------------------------
            | BOTONES IZQUIERDA / DERECHA
            |--------------------------------------------------------------------------
            */

            function distanciaDesplazamiento()
            {
                const tarjeta =
                    slider.querySelector(
                        '.producto-slide'
                    );


                if (!tarjeta) {
                    return 300;
                }


                return (
                    tarjeta.offsetWidth
                    +
                    20
                );
            }


            if (botonAnterior) {

                botonAnterior.addEventListener(
                    'click',
                    function ()
                    {
                        slider.scrollBy({
                            left:
                                -distanciaDesplazamiento(),

                            behavior:
                                'smooth'
                        });
                    }
                );
            }


            if (botonSiguiente) {

                botonSiguiente.addEventListener(
                    'click',
                    function ()
                    {
                        slider.scrollBy({
                            left:
                                distanciaDesplazamiento(),

                            behavior:
                                'smooth'
                        });
                    }
                );
            }


            /*
            |--------------------------------------------------------------------------
            | ARRASTRAR CON EL MOUSE
            |--------------------------------------------------------------------------
            */

            let presionado = false;

            let inicioX = 0;

            let scrollInicial = 0;


            slider.addEventListener(
                'mousedown',
                function (event)
                {
                    presionado = true;

                    slider.classList.add(
                        'arrastrando'
                    );


                    inicioX =
                        event.pageX
                        -
                        slider.offsetLeft;


                    scrollInicial =
                        slider.scrollLeft;
                }
            );


            slider.addEventListener(
                'mouseleave',
                function ()
                {
                    presionado = false;

                    slider.classList.remove(
                        'arrastrando'
                    );
                }
            );


            slider.addEventListener(
                'mouseup',
                function ()
                {
                    presionado = false;

                    slider.classList.remove(
                        'arrastrando'
                    );
                }
            );


            slider.addEventListener(
                'mousemove',
                function (event)
                {
                    if (!presionado) {
                        return;
                    }


                    event.preventDefault();


                    const posicion =
                        event.pageX
                        -
                        slider.offsetLeft;


                    const movimiento =
                        (
                            posicion
                            -
                            inicioX
                        )
                        *
                        1.3;


                    slider.scrollLeft =
                        scrollInicial
                        -
                        movimiento;
                }
            );


            /*
            |--------------------------------------------------------------------------
            | RUEDA DEL MOUSE
            |--------------------------------------------------------------------------
            */

            slider.addEventListener(
                'wheel',
                function (event)
                {
                    if (
                        Math.abs(event.deltaY)
                        >
                        Math.abs(event.deltaX)
                    ) {

                        event.preventDefault();


                        slider.scrollBy({
                            left:
                                event.deltaY,

                            behavior:
                                'smooth'
                        });
                    }
                },
                {
                    passive: false
                }
            );
        }
    );

</script>

@endpush