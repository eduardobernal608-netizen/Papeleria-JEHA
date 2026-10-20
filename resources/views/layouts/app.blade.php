<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Sistema de Papelería')</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
    >

    <style>
        :root {
            --sidebar-width: 250px;
            --navy: #17324d;
            --navy-dark: #12283d;
            --teal: #2f8b8d;
            --teal-dark: #267476;
            --gold: #d89b2b;
            --gold-dark: #bc8120;
            --bg: #f4f6f8;
            --border: #e3e8ee;
            --text: #1f2937;
            --muted: #6b7280;
        }

        * {
            box-sizing: border-box;
        }

        html {
            width: 100%;
            min-height: 100%;
        }

        body {
            margin: 0;
            padding: 0;
            padding-left: var(--sidebar-width);

            width: 100%;
            min-height: 100vh;

            font-family: Arial, Helvetica, sans-serif;

            background: var(--bg);
            color: var(--text);

            overflow-x: hidden;
        }

        /* ==========================
           SIDEBAR
        ========================== */

        .sidebar {
            position: fixed;

            top: 0;
            left: 0;
            bottom: 0;

            width: var(--sidebar-width);

            background: var(--navy-dark);
            color: white;

            overflow-y: auto;
            overflow-x: hidden;

            z-index: 1000;
        }

        .brand {
            padding: 24px 22px;

            border-bottom:
                1px solid rgba(255,255,255,.10);
        }

        .brand-title {
            margin: 0;

            font-size: 22px;
            font-weight: 700;
        }

        .brand-subtitle {
            margin: 3px 0 0;

            font-size: 13px;

            color: #cbd5e1;
        }

        .sidebar-menu {
            padding: 18px 12px 30px;
        }

        .menu-title {
            padding: 0 12px;

            margin-top: 14px;
            margin-bottom: 6px;

            color: #9db1c5;

            font-size: 11px;

            text-transform: uppercase;

            letter-spacing: 1px;
        }

        .sidebar-link {
            display: flex;
            align-items: center;

            gap: 12px;

            padding: 11px 13px;

            margin-bottom: 4px;

            color: #e2e8f0;

            text-decoration: none;

            border-radius: 8px;

            white-space: nowrap;

            transition: .2s;
        }

        .sidebar-link i {
            width: 20px;
            min-width: 20px;

            font-size: 17px;
        }

        .sidebar-link:hover {
            color: white;

            background:
                rgba(255,255,255,.10);
        }

        .sidebar-link.active {
            background: var(--teal);

            color: white;

            font-weight: 600;
        }

        /* ==========================
           CONTENIDO PRINCIPAL
        ========================== */

        .main {
            width: 100%;
            min-width: 0;
            min-height: 100vh;

            margin: 0;
            padding: 0;

            overflow-x: hidden;
        }

        /* ==========================
           TOPBAR
        ========================== */

        .topbar {
            position: sticky;

            top: 0;

            z-index: 900;

            width: 100%;

            min-height: 72px;

            padding: 12px 28px;

            display: flex;
            align-items: center;
            justify-content: space-between;

            gap: 20px;

            background: white;

            border-bottom:
                1px solid var(--border);
        }

        .topbar-title {
            margin: 0;

            font-size: 20px;
            font-weight: 700;
        }

        .topbar-subtitle {
            margin: 2px 0 0;

            color: var(--muted);

            font-size: 13px;
        }

        .user-area {
            display: flex;
            align-items: center;

            gap: 12px;

            flex-shrink: 0;
        }

        .user-info {
            text-align: right;

            line-height: 1.2;
        }

        .user-name {
            font-size: 14px;

            font-weight: 700;
        }

        .user-role {
            color: var(--muted);

            font-size: 12px;
        }

        .user-icon {
            width: 40px;
            height: 40px;

            min-width: 40px;

            display: flex;
            align-items: center;
            justify-content: center;

            border-radius: 50%;

            background: #edf2f7;

            color: var(--navy);

            font-size: 19px;
        }

        .btn-logout {
            padding: 9px 14px;

            border: 0;

            border-radius: 8px;

            background: #dc2626;

            color: white;

            font-weight: 600;

            white-space: nowrap;
        }

        .btn-logout:hover {
            background: #b91c1c;
        }

        /* ==========================
           CONTENT
        ========================== */

        .content {
            width: 100%;
            max-width: 100%;

            padding: 28px;

            overflow-x: hidden;
        }

        .page-title {
            color: var(--navy);

            font-weight: 700;
        }

        /* ==========================
           CARDS
        ========================== */

        .card {
            width: 100%;

            border:
                1px solid var(--border);

            border-radius: 14px;

            box-shadow:
                0 3px 12px
                rgba(15,23,42,.05);
        }

        .card.stat {
            transition: .2s;
        }

        .card.stat:hover {
            transform:
                translateY(-2px);

            box-shadow:
                0 6px 18px
                rgba(15,23,42,.09);
        }

        /* ==========================
           BOTONES
        ========================== */

        .btn-gold {
            background:
                var(--gold);

            color: white;

            border: none;

            font-weight: 600;
        }

        .btn-gold:hover {
            background:
                var(--gold-dark);

            color: white;
        }

        /* ==========================
           TABLAS
        ========================== */

        .table-responsive {
            width: 100%;
            max-width: 100%;

            overflow-x: auto;
        }

        .table {
            width: 100%;

            margin-bottom: 0;
        }

        .table thead th {
            background: #f1f5f9;

            color: #334155;

            font-size: 13px;

            border-bottom:
                1px solid var(--border);

            white-space: nowrap;
        }

        .table td {
            vertical-align: middle;
        }

        /* ==========================
           FORMULARIOS
        ========================== */

        .form-control,
        .form-select {
            padding: 10px 12px;

            border-radius: 8px;
        }

        .form-control:focus,
        .form-select:focus {
            border-color:
                var(--teal);

            box-shadow:
                0 0 0 .2rem
                rgba(47,139,141,.15);
        }

        /* ==========================
           ALERTAS
        ========================== */

        .alert-success-custom {
            padding: 12px 15px;

            margin-bottom: 20px;

            border:
                1px solid #86efac;

            border-radius: 9px;

            background: #dcfce7;

            color: #166534;
        }

        .alert-error-custom {
            padding: 12px 15px;

            margin-bottom: 20px;

            border:
                1px solid #fecaca;

            border-radius: 9px;

            background: #fee2e2;

            color: #991b1b;
        }

        /* ==========================
           MODALES
        ========================== */

        .modal {
            z-index: 1060;
        }

        .modal-backdrop {
            z-index: 1050;
        }

        /* ==========================
           RESPONSIVE
        ========================== */

        @media (max-width: 900px) {

            :root {
                --sidebar-width: 210px;
            }

            .content {
                padding: 20px;
            }

            .topbar {
                padding-left: 18px;
                padding-right: 18px;
            }

            .user-info {
                display: none;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

@php
    $permisosUsuario =
        session('permisos_usuario', []);

    $esAdministrador =
        (int) session('id_rol') === 1;

    $puede = function ($permiso) use (
        $permisosUsuario,
        $esAdministrador
    ) {
        return $esAdministrador ||
            in_array(
                $permiso,
                $permisosUsuario
            );
    };
@endphp


<aside class="sidebar">

    <div class="brand">

        <h2 class="brand-title">
            Papelería
        </h2>

        <p class="brand-subtitle">
            Sistema de administración
        </p>

    </div>


    <div class="sidebar-menu">

        <div class="menu-title">
            Principal
        </div>


        <a
            href="{{ route('dashboard') }}"
            class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
        >

            <i class="bi bi-grid"></i>

            <span>
                Inicio
            </span>

        </a>


        @if(
            $puede('productos.ver') ||
            $puede('categorias.ver') ||
            $puede('marcas.ver') ||
            $puede('entradas.ver')
        )

            <div class="menu-title">
                Inventario
            </div>

        @endif


        @if($puede('productos.ver'))

            <a
                href="{{ route(
                    'modulos.index',
                    ['modulo' => 'productos']
                ) }}"
                class="sidebar-link {{ request()->route('modulo') == 'productos' ? 'active' : '' }}"
            >

                <i class="bi bi-box-seam"></i>

                <span>
                    Productos
                </span>

            </a>

        @endif


        @if($puede('categorias.ver'))

            <a
                href="{{ route(
                    'modulos.index',
                    ['modulo' => 'categorias']
                ) }}"
                class="sidebar-link {{ request()->route('modulo') == 'categorias' ? 'active' : '' }}"
            >

                <i class="bi bi-tags"></i>

                <span>
                    Categorías
                </span>

            </a>

        @endif


        @if($puede('marcas.ver'))

            <a
                href="{{ route(
                    'modulos.index',
                    ['modulo' => 'marcas']
                ) }}"
                class="sidebar-link {{ request()->route('modulo') == 'marcas' ? 'active' : '' }}"
            >

                <i class="bi bi-bookmark"></i>

                <span>
                    Marcas
                </span>

            </a>

        @endif


        @if($puede('entradas.ver'))

            <a
                href="{{ route(
                    'modulos.index',
                    ['modulo' => 'entradas']
                ) }}"
                class="sidebar-link {{ request()->route('modulo') == 'entradas' ? 'active' : '' }}"
            >

                <i class="bi bi-box-arrow-in-down"></i>

                <span>
                    Entradas
                </span>

            </a>

        @endif


        @if(
            $puede('ticket.ver') ||
            $puede('venta_productos.ver') ||
            $puede('venta_servicios.ver')
        )

            <div class="menu-title">
                Ventas
            </div>

        @endif


        @if($puede('ticket.ver'))

            <a
                href="{{ route(
                    'modulos.index',
                    ['modulo' => 'ticket']
                ) }}"
                class="sidebar-link {{ request()->route('modulo') == 'ticket' ? 'active' : '' }}"
            >

                <i class="bi bi-receipt"></i>

                <span>
                    Tickets
                </span>

            </a>

        @endif


        @if($puede('venta_productos.ver'))

            <a
                href="{{ route(
                    'modulos.index',
                    ['modulo' => 'venta_productos']
                ) }}"
                class="sidebar-link {{ request()->route('modulo') == 'venta_productos' ? 'active' : '' }}"
            >

                <i class="bi bi-cart"></i>

                <span>
                    Venta productos
                </span>

            </a>

        @endif


        @if($puede('venta_servicios.ver'))

            <a
                href="{{ route(
                    'modulos.index',
                    ['modulo' => 'venta_servicios']
                ) }}"
                class="sidebar-link {{ request()->route('modulo') == 'venta_servicios' ? 'active' : '' }}"
            >

                <i class="bi bi-cash-coin"></i>

                <span>
                    Venta servicios
                </span>

            </a>

        @endif


        @if(
            $puede('servicios.ver') ||
            $puede('tipo_servicios.ver')
        )

            <div class="menu-title">
                Servicios
            </div>

        @endif


        @if($puede('servicios.ver'))

            <a
                href="{{ route(
                    'modulos.index',
                    ['modulo' => 'servicios']
                ) }}"
                class="sidebar-link {{ request()->route('modulo') == 'servicios' ? 'active' : '' }}"
            >

                <i class="bi bi-tools"></i>

                <span>
                    Servicios
                </span>

            </a>

        @endif


        @if($puede('tipo_servicios.ver'))

            <a
                href="{{ route(
                    'modulos.index',
                    ['modulo' => 'tipo_servicios']
                ) }}"
                class="sidebar-link {{ request()->route('modulo') == 'tipo_servicios' ? 'active' : '' }}"
            >

                <i class="bi bi-list-ul"></i>

                <span>
                    Tipos de servicio
                </span>

            </a>

        @endif


        @if(
            $puede('empleados.ver') ||
            $esAdministrador
        )

            <div class="menu-title">
                Administración
            </div>

        @endif


        @if($puede('empleados.ver'))

            <a
                href="{{ route(
                    'modulos.index',
                    ['modulo' => 'empleados']
                ) }}"
                class="sidebar-link {{ request()->route('modulo') == 'empleados' ? 'active' : '' }}"
            >

                <i class="bi bi-people"></i>

                <span>
                    Empleados
                </span>

            </a>

        @endif


        @if($esAdministrador)

            <a
                href="{{ route('usuarios.index') }}"
                class="sidebar-link {{ request()->routeIs('usuarios.*') ? 'active' : '' }}"
            >

                <i class="bi bi-person-gear"></i>

                <span>
                    Usuarios
                </span>

            </a>


            <a
                href="{{ route('permisos.index') }}"
                class="sidebar-link {{ request()->routeIs('permisos.*') ? 'active' : '' }}"
            >

                <i class="bi bi-shield-lock"></i>

                <span>
                    Permisos
                </span>

            </a>

        @endif

    </div>

</aside>



<main class="main">

    <header class="topbar">

        <div>

            <h1 class="topbar-title">
                @yield(
                    'page-title',
                    'Sistema de Papelería'
                )
            </h1>

            <p class="topbar-subtitle">
                Administración y control
            </p>

        </div>


        <div class="user-area">

            <div class="user-info">

                <div class="user-name">
                    {{ session('nombre_usuario') }}
                </div>

                <div class="user-role">
                    {{ session('rol') }}
                </div>

            </div>


            <div class="user-icon">
                <i class="bi bi-person"></i>
            </div>


            <form
                method="POST"
                action="{{ route('logout') }}"
                class="m-0"
            >

                @csrf

                <button
                    type="submit"
                    class="btn-logout"
                >

                    <i class="bi bi-box-arrow-right"></i>

                    Cerrar sesión

                </button>

            </form>

        </div>

    </header>


    <section class="content">

        @if(session('success'))

            <div class="alert-success-custom">
                {{ session('success') }}
            </div>

        @endif


        @if(session('error'))

            <div class="alert-error-custom">
                {{ session('error') }}
            </div>

        @endif


        @yield('content')

    </section>

</main>


<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
></script>

@stack('scripts')

</body>
</html>