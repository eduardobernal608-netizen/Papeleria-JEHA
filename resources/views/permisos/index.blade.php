@extends('layouts.app')

@section('content')

<style>
    .permisos-container {
        max-width: 1100px;
        margin: 30px auto;
        padding: 0 20px;
    }

    .permisos-card {
        background: white;
        border-radius: 14px;
        padding: 28px;
        box-shadow: 0 4px 18px rgba(0,0,0,.08);
    }

    .permisos-titulo {
        font-size: 26px;
        font-weight: bold;
        margin-bottom: 6px;
    }

    .permisos-subtitulo {
        color: #6b7280;
        margin-bottom: 25px;
    }

    .selector-rol {
        margin-bottom: 25px;
    }

    .selector-rol label {
        display: block;
        font-weight: bold;
        margin-bottom: 8px;
    }

    .selector-rol select {
        width: 100%;
        max-width: 350px;
        padding: 10px 12px;
        border: 1px solid #d1d5db;
        border-radius: 8px;
        font-size: 15px;
    }

    .tabla-permisos {
        width: 100%;
        border-collapse: collapse;
        overflow: hidden;
        border-radius: 10px;
    }

    .tabla-permisos th {
        background: #1f2937;
        color: white;
        padding: 13px;
        text-align: center;
    }

    .tabla-permisos th:first-child {
        text-align: left;
    }

    .tabla-permisos td {
        padding: 13px;
        border-bottom: 1px solid #e5e7eb;
        text-align: center;
    }

    .tabla-permisos td:first-child {
        text-align: left;
        font-weight: 600;
    }

    .tabla-permisos tr:hover {
        background: #f9fafb;
    }

    .tabla-permisos input[type="checkbox"] {
        width: 19px;
        height: 19px;
        cursor: pointer;
    }

    .boton-contenedor {
        margin-top: 25px;
        text-align: right;
    }

    .btn-guardar {
        border: none;
        padding: 11px 24px;
        border-radius: 8px;
        font-weight: bold;
        cursor: pointer;
        background: #1f2937;
        color: white;
    }

    .btn-guardar:hover {
        opacity: .90;
    }

    .mensaje-exito {
        background: #dcfce7;
        border: 1px solid #86efac;
        color: #166534;
        padding: 12px;
        border-radius: 8px;
        margin-bottom: 20px;
    }
</style>

@php
    $nombresModulos = [
        'productos' => 'Productos',
        'categorias' => 'Categorías',
        'marcas' => 'Marcas',
        'entradas' => 'Entradas',
        'ticket' => 'Tickets',
        'venta_productos' => 'Venta de productos',
        'venta_servicios' => 'Venta de servicios',
        'servicios' => 'Servicios',
        'tipo_servicios' => 'Tipos de servicio',
        'empleados' => 'Empleados'
    ];

    $acciones = ['ver', 'crear', 'editar', 'borrar'];
@endphp

<div class="permisos-container">

    <div class="permisos-card">

        <div class="permisos-titulo">
            Administración de permisos
        </div>

        <div class="permisos-subtitulo">
            Selecciona un rol y configura las acciones que puede realizar.
        </div>

        @if(session('success'))
            <div class="mensaje-exito">
                {{ session('success') }}
            </div>
        @endif

        <form method="GET"
              action="{{ route('permisos.index') }}"
              class="selector-rol">

            <label>Rol</label>

            <select name="rol"
                    onchange="this.form.submit()">

                @foreach($roles as $rol)
                    <option value="{{ $rol->id_rol }}"
                        {{ $idRol == $rol->id_rol ? 'selected' : '' }}>
                        {{ $rol->nombre }}
                    </option>
                @endforeach

            </select>

        </form>

        <form method="POST"
              action="{{ route('permisos.guardar') }}">

            @csrf

            <input type="hidden"
                   name="id_rol"
                   value="{{ $idRol }}">

            <table class="tabla-permisos">

                <thead>
                    <tr>
                        <th>Módulo</th>
                        <th>Ver</th>
                        <th>Crear</th>
                        <th>Editar</th>
                        <th>Borrar</th>
                    </tr>
                </thead>

                <tbody>

                    @foreach($modulos as $nombreModulo => $permisosModulo)

                        <tr>

                            <td>
                                {{ $nombresModulos[$nombreModulo] ?? ucfirst($nombreModulo) }}
                            </td>

                            @foreach($acciones as $accion)

                                @php
                                    $permiso = $permisosModulo
                                        ->firstWhere('accion', $accion);
                                @endphp

                                <td>

                                    @if($permiso)

                                        <input
                                            type="checkbox"
                                            name="permisos[]"
                                            value="{{ $permiso->id_permiso }}"
                                            {{ in_array($permiso->id_permiso, $permisosRol) ? 'checked' : '' }}
                                        >

                                    @else
                                        —
                                    @endif

                                </td>

                            @endforeach

                        </tr>

                    @endforeach

                </tbody>

            </table>

            <div class="boton-contenedor">

                <button type="submit"
                        class="btn-guardar">
                    Guardar permisos
                </button>

            </div>

        </form>

    </div>

</div>

@endsection