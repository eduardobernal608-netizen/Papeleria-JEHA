<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Papelería JEHA')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --azul: #183B4E;
            --azul2: #27556A;
            --verde: #3F7D73;
            --verde2: #5C9C91;
            --dorado: #D9A441;
            --crema: #F6F3EE;
            --blanco: #ffffff;
            --texto: #24343D;
            --gris: #6B7B83;
            --borde: #E3E7E9;
            --rojo: #D9534F;
            --sombra: 0 10px 30px rgba(24, 59, 78, .08);
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            background: linear-gradient(180deg, #f5f7f8 0%, #f6f3ee 100%);
            color: var(--texto);
        }

        .cliente-navbar {
            position: sticky;
            top: 0;
            z-index: 1000;
            background: rgba(255, 255, 255, .96);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid var(--borde);
            box-shadow: 0 4px 18px rgba(24, 59, 78, .05);
        }

        .navbar-container {
            max-width: 1320px;
            margin: 0 auto;
            min-height: 78px;
            padding: 10px 22px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
        }

        .marca {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            min-width: 250px;
        }

        .marca-icono {
            width: 50px;
            height: 50px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, var(--azul), var(--verde));
            color: white;
            font-size: 22px;
            box-shadow: 0 8px 20px rgba(24, 59, 78, .18);
            transition: .25s ease;
        }

        .marca:hover .marca-icono {
            transform: translateY(-3px) rotate(-4deg);
        }

        .marca-nombre {
            font-size: 21px;
            font-weight: 800;
            color: var(--azul);
            line-height: 1.1;
        }

        .marca-subtitulo {
            font-size: 12px;
            color: var(--gris);
            margin-top: 3px;
        }

        .cliente-nav {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            flex: 1;
        }

        .cliente-nav a {
            text-decoration: none;
            color: #4b5e68;
            padding: 10px 16px;
            border-radius: 12px;
            font-size: 15px;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: .22s ease;
        }

        .cliente-nav a:hover {
            background: #eef4f3;
            color: var(--azul);
            transform: translateY(-2px);
        }

        .cliente-nav a.active {
            background: linear-gradient(135deg, var(--verde), var(--verde2));
            color: #fff;
            font-weight: 700;
            box-shadow: 0 8px 16px rgba(63, 125, 115, .18);
        }

        .usuario-area {
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 250px;
            justify-content: flex-end;
        }

        .usuario-info {
            text-align: right;
            line-height: 1.2;
        }

        .usuario-nombre {
            font-size: 13px;
            font-weight: 700;
            color: var(--azul);
            max-width: 180px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .usuario-rol {
            font-size: 11px;
            color: var(--gris);
        }

        .usuario-icono {
            width: 41px;
            height: 41px;
            border-radius: 50%;
            background: #edf4f2;
            color: var(--verde);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
        }

        .btn-salir {
            border: 1px solid #f2cccc;
            background: #fff8f8;
            color: var(--rojo);
            height: 40px;
            padding: 0 14px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 7px;
            transition: .25s ease;
        }

        .btn-salir:hover {
            background: #fdeeee;
            transform: translateY(-2px);
        }

        .cliente-contenido {
            max-width: 1320px;
            margin: 0 auto;
            padding: 28px 22px 50px;
        }

        .hero-papeleria {
            position: relative;
            overflow: hidden;
            border-radius: 28px;
            background:
                linear-gradient(135deg, rgba(24, 59, 78, .96), rgba(39, 85, 106, .95)),
                linear-gradient(45deg, rgba(63, 125, 115, .35), rgba(217, 164, 65, .15));
            color: white;
            padding: 42px 40px;
            box-shadow: var(--sombra);
            margin-bottom: 28px;
        }

        .hero-papeleria::before {
            content: "";
            position: absolute;
            width: 260px;
            height: 260px;
            border-radius: 50%;
            background: rgba(255, 255, 255, .06);
            right: -60px;
            top: -60px;
        }

        .hero-papeleria::after {
            content: "";
            position: absolute;
            width: 180px;
            height: 180px;
            border-radius: 30px;
            background: rgba(255, 255, 255, .05);
            left: -35px;
            bottom: -50px;
            transform: rotate(25deg);
        }

        .hero-minitexto {
            font-size: 14px;
            opacity: .9;
            margin-bottom: 10px;
        }

        .hero-titulo {
            font-size: 50px;
            font-weight: 800;
            line-height: 1.08;
            margin-bottom: 14px;
        }

        .hero-texto {
            font-size: 19px;
            line-height: 1.6;
            max-width: 760px;
            color: rgba(255, 255, 255, .92);
            margin-bottom: 22px;
        }

        .hero-botones {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
        }

        .btn-principal {
            background: var(--dorado);
            color: white;
            border: none;
            border-radius: 12px;
            padding: 12px 18px;
            font-weight: 700;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: .25s ease;
        }

        .btn-principal:hover {
            transform: translateY(-2px);
            background: #c99227;
            color: white;
        }

        .btn-secundario {
            background: rgba(255, 255, 255, .08);
            color: white;
            border: 1px solid rgba(255, 255, 255, .25);
            border-radius: 12px;
            padding: 12px 18px;
            font-weight: 700;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: .25s ease;
        }

        .btn-secundario:hover {
            transform: translateY(-2px);
            background: rgba(255, 255, 255, .14);
            color: white;
        }

        .cliente-card {
            background: #fff;
            border: 1px solid var(--borde);
            border-radius: 22px;
            box-shadow: var(--sombra);
            transition: .28s ease;
        }

        .cliente-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 18px 35px rgba(24, 59, 78, .12);
        }

        .resumen-card {
            padding: 26px;
            height: 100%;
        }

        .resumen-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 18px;
        }

        .resumen-titulo {
            font-size: 15px;
            color: var(--gris);
        }

        .resumen-icono {
            width: 56px;
            height: 56px;
            border-radius: 16px;
            background: linear-gradient(135deg, #edf5f3, #f6efe1);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--verde);
            font-size: 24px;
        }

        .resumen-numero {
            font-size: 42px;
            font-weight: 800;
            color: var(--azul);
            line-height: 1;
            margin-bottom: 8px;
        }

        .resumen-texto {
            font-size: 14px;
            color: var(--gris);
        }

        .seccion-titulo {
            font-size: 20px;
            font-weight: 800;
            color: var(--azul);
            margin-bottom: 18px;
        }

        .seccion-subtitulo {
            font-size: 14px;
            color: var(--gris);
            margin-top: -8px;
            margin-bottom: 20px;
        }

        .buscador-card {
            padding: 22px;
            margin-bottom: 26px;
        }

        .buscador-box {
            display: flex;
            align-items: center;
            overflow: hidden;
            border: 1px solid var(--borde);
            border-radius: 16px;
            background: #fff;
        }

        .buscador-icono {
            width: 58px;
            text-align: center;
            color: var(--azul2);
            font-size: 20px;
        }

        .buscador-input {
            border: none !important;
            box-shadow: none !important;
            min-height: 58px;
            font-size: 16px;
        }

        .buscador-btn {
            min-width: 120px;
            height: 58px;
            border: none;
            background: linear-gradient(135deg, var(--verde), var(--verde2));
            color: white;
            font-weight: 700;
            font-size: 16px;
            transition: .25s ease;
        }

        .buscador-btn:hover {
            background: linear-gradient(135deg, var(--azul2), var(--verde));
        }

        .producto-card,
        .servicio-card {
            padding: 22px;
            height: 100%;
            position: relative;
            overflow: hidden;
        }

        .producto-card::after,
        .servicio-card::after {
            content: "";
            position: absolute;
            right: -25px;
            top: -25px;
            width: 100px;
            height: 100px;
            background: radial-gradient(circle, rgba(217,164,65,.15), rgba(217,164,65,0));
            border-radius: 50%;
        }

        .producto-superior,
        .servicio-superior {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 18px;
        }

        .producto-icono,
        .servicio-icono {
            width: 62px;
            height: 62px;
            border-radius: 18px;
            background: linear-gradient(135deg, #f5efe3, #edf6f3);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            color: var(--verde);
            box-shadow: inset 0 0 0 1px #e8eceb;
        }

        .stock-badge {
            background: linear-gradient(135deg, var(--verde), var(--verde2));
            color: white;
            font-size: 13px;
            font-weight: 700;
            padding: 7px 13px;
            border-radius: 999px;
        }

        .producto-categoria,
        .servicio-tipo {
            font-size: 14px;
            color: var(--gris);
            margin-bottom: 6px;
        }

        .producto-nombre,
        .servicio-nombre {
            font-size: 19px;
            font-weight: 800;
            color: var(--azul);
            line-height: 1.3;
            margin-bottom: 10px;
            min-height: 50px;
        }

        .producto-marca,
        .servicio-descripcion {
            font-size: 14px;
            color: var(--gris);
            margin-bottom: 18px;
            display: flex;
            align-items: center;
            gap: 7px;
        }

        .producto-precio,
        .servicio-precio {
            font-size: 18px;
            font-weight: 800;
            color: var(--azul);
            margin-bottom: 16px;
        }

        .producto-footer,
        .servicio-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }

        .btn-detalle {
            border: 1px solid #d5e0dc;
            background: #fff;
            color: var(--azul);
            border-radius: 12px;
            padding: 10px 14px;
            font-size: 14px;
            font-weight: 700;
            text-decoration: none;
            transition: .25s ease;
        }

        .btn-detalle:hover {
            background: #f3f7f6;
            color: var(--azul);
        }

        .promo-strip {
            margin: 30px 0;
            padding: 22px 24px;
            background: linear-gradient(135deg, #fff, #f5efe3);
            border: 1px solid #ecdcbf;
            border-radius: 20px;
            box-shadow: var(--sombra);
        }

        .promo-strip h3 {
            margin: 0 0 8px;
            font-size: 24px;
            font-weight: 800;
            color: var(--azul);
        }

        .promo-strip p {
            margin: 0;
            color: var(--gris);
            font-size: 15px;
        }

        .empty-state {
            text-align: center;
            background: #fff;
            border: 1px dashed #d4dfdb;
            border-radius: 20px;
            padding: 50px 20px;
            color: var(--gris);
        }

        .empty-state i {
            font-size: 44px;
            color: var(--verde);
            margin-bottom: 12px;
            display: block;
        }

        @media (max-width: 991px) {
            .navbar-container {
                flex-wrap: wrap;
            }

            .cliente-nav {
                width: 100%;
                order: 3;
                justify-content: flex-start;
                border-top: 1px solid var(--borde);
                padding-top: 10px;
            }

            .hero-titulo {
                font-size: 36px;
            }

            .hero-texto {
                font-size: 17px;
            }
        }

        @media (max-width: 576px) {
            .cliente-contenido {
                padding: 20px 14px 40px;
            }

            .marca-subtitulo,
            .usuario-info {
                display: none;
            }

            .hero-papeleria {
                padding: 28px 24px;
            }

            .hero-titulo {
                font-size: 28px;
            }

            .buscador-box {
                flex-wrap: wrap;
            }

            .buscador-btn {
                width: 100%;
            }

            .btn-salir span {
                display: none;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

    <header class="cliente-navbar">
        <div class="navbar-container">

            <a href="{{ route('cliente.inicio') }}" class="marca">
                <div class="marca-icono">
                    <i class="bi bi-shop"></i>
                </div>

                <div>
                    <div class="marca-nombre">Papelería JEHA</div>
                    <div class="marca-subtitulo">Útiles, impresiones y servicios escolares</div>
                </div>
            </a>

            <nav class="cliente-nav">
                <a href="{{ route('cliente.inicio') }}" class="{{ request()->routeIs('cliente.inicio') ? 'active' : '' }}">
                    <i class="bi bi-house-door"></i>
                    Inicio
                </a>

                <a href="{{ route('cliente.productos') }}" class="{{ request()->routeIs('cliente.productos') ? 'active' : '' }}">
                    <i class="bi bi-box-seam"></i>
                    Productos
                </a>

                <a href="{{ route('cliente.servicios') }}" class="{{ request()->routeIs('cliente.servicios') ? 'active' : '' }}">
                    <i class="bi bi-tools"></i>
                    Servicios
                </a>
            </nav>

            <div class="usuario-area">
                <div class="usuario-info">
                    <div class="usuario-nombre">{{ session('nombre_usuario') }}</div>
                    <div class="usuario-rol">Cliente</div>
                </div>

                <div class="usuario-icono">
                    <i class="bi bi-person"></i>
                </div>

                <form method="POST" action="{{ route('logout') }}" class="m-0">
                    @csrf
                    <button type="submit" class="btn-salir">
                        <i class="bi bi-box-arrow-right"></i>
                        <span>Salir</span>
                    </button>
                </form>
            </div>

        </div>
    </header>

    <main class="cliente-contenido">
        @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @stack('scripts')
</body>

</html>