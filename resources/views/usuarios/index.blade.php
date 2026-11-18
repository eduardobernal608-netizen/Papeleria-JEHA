@extends('layouts.app')

@section('title', 'Usuarios')

@section('page-title', 'Administración de usuarios')


@section('content')


<style>

    .usuario-card {
        border: 0;
        border-radius: 16px;
        box-shadow: 0 4px 18px rgba(0, 0, 0, .06);
    }


    .buscador-usuarios {
        max-width: 520px;
    }


    .rol-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;

        padding: 7px 11px;

        border-radius: 20px;

        font-size: 13px;

        background: #eef3f7;
        color: #173b57;
    }


    .usuario-avatar {
        width: 38px;
        height: 38px;

        border-radius: 50%;

        background: #edf6f6;
        color: #2f8b8d;

        display: flex;
        justify-content: center;
        align-items: center;

        font-size: 18px;

        flex-shrink: 0;
    }


    .usuario-nombre {
        font-weight: 600;
    }


    .usuario-correo {
        color: #6c757d;
        font-size: 13px;
    }


    .sin-resultados {
        display: none;
    }

</style>



<div
    class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4"
>

    <div>

        <h1 class="page-title mb-1">
            Administración de usuarios
        </h1>

        <p class="text-secondary mb-0">
            Busca usuarios registrados y administra su rol dentro del sistema.
        </p>

    </div>

</div>



@if(session('success'))

    <div
        class="alert alert-success alert-dismissible fade show"
    >

        <i class="bi bi-check-circle me-2"></i>

        {{ session('success') }}


        <button
            type="button"
            class="btn-close"
            data-bs-dismiss="alert"
        ></button>

    </div>

@endif



@if(session('error'))

    <div
        class="alert alert-danger alert-dismissible fade show"
    >

        <i
            class="bi bi-exclamation-triangle me-2"
        ></i>

        {{ session('error') }}


        <button
            type="button"
            class="btn-close"
            data-bs-dismiss="alert"
        ></button>

    </div>

@endif



@if($errors->any())

    <div
        class="alert alert-danger alert-dismissible fade show"
    >

        <strong>
            Revisa la información:
        </strong>


        <ul class="mb-0 mt-2">

            @foreach($errors->all() as $error)

                <li>
                    {{ $error }}
                </li>

            @endforeach

        </ul>


        <button
            type="button"
            class="btn-close"
            data-bs-dismiss="alert"
        ></button>

    </div>

@endif



<div class="card usuario-card p-4">


    <div
        class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4"
    >

        <div>

            <h4 class="mb-1">
                Usuarios registrados
            </h4>

            <p class="text-secondary mb-0">

                Todos los usuarios se registran inicialmente
                como clientes.

            </p>

        </div>


        <div class="buscador-usuarios w-100">

            <div class="input-group">

                <span class="input-group-text">

                    <i class="bi bi-search"></i>

                </span>


                <input
                    type="text"
                    id="buscarUsuario"
                    class="form-control"
                    placeholder="Buscar por nombre, correo o rol..."
                    autocomplete="off"
                >


                <button
                    type="button"
                    id="limpiarBusquedaUsuario"
                    class="btn btn-outline-secondary"
                >

                    <i class="bi bi-x-lg"></i>

                </button>

            </div>

        </div>

    </div>



    <div class="table-responsive">

        <table
            class="table table-hover align-middle"
            id="tablaUsuarios"
        >

            <thead>

                <tr>

                    <th>
                        Usuario
                    </th>

                    <th>
                        Rol actual
                    </th>

                    <th>
                        Empleado relacionado
                    </th>

                    <th class="text-end">
                        Acción
                    </th>

                </tr>

            </thead>


            <tbody>

                @forelse($usuarios as $usuario)

                    @php

                        $nombreEmpleado = '';

                        if ($usuario->id_empleado) {

                            $nombreEmpleado = trim(
                                $usuario->empleado_nombre .
                                ' ' .
                                $usuario->apellido_paterno .
                                ' ' .
                                ($usuario->apellido_materno ?? '')
                            );
                        }

                    @endphp


                    <tr
                        class="fila-usuario"
                        data-busqueda="{{
                            strtolower(
                                $usuario->nombre .
                                ' ' .
                                $usuario->correo .
                                ' ' .
                                $usuario->rol .
                                ' ' .
                                $nombreEmpleado
                            )
                        }}"
                    >


                        <td>

                            <div
                                class="d-flex align-items-center gap-3"
                            >

                                <div class="usuario-avatar">

                                    <i class="bi bi-person"></i>

                                </div>


                                <div>

                                    <div class="usuario-nombre">

                                        {{ $usuario->nombre }}


                                        @if(
                                            $usuario->id_usuario ==
                                            session('id_usuario')
                                        )

                                            <span
                                                class="badge bg-primary ms-1"
                                            >
                                                Tú
                                            </span>

                                        @endif

                                    </div>


                                    <div class="usuario-correo">

                                        {{ $usuario->correo }}

                                    </div>

                                </div>

                            </div>

                        </td>



                        <td>

                            <span class="rol-badge">

                                <i class="bi bi-shield-check"></i>

                                {{ $usuario->rol }}

                            </span>

                        </td>



                        <td>

                            @if($usuario->id_empleado)

                                <div>

                                    <i
                                        class="bi bi-person-badge me-1"
                                    ></i>

                                    {{ $nombreEmpleado }}

                                </div>

                            @else

                                <span class="text-secondary">

                                    No aplica

                                </span>

                            @endif

                        </td>



                        <td class="text-end">


                            @if(
                                $usuario->id_usuario ==
                                session('id_usuario')
                            )

                                <span
                                    class="text-secondary small"
                                >

                                    Cuenta actual

                                </span>


                            @else

                                <button
                                    type="button"
                                    class="btn btn-sm btn-outline-primary"
                                    data-bs-toggle="modal"
                                    data-bs-target="#rolUsuario{{ $usuario->id_usuario }}"
                                >

                                    <i
                                        class="bi bi-person-gear"
                                    ></i>

                                    Cambiar rol

                                </button>

                            @endif

                        </td>

                    </tr>


                @empty

                    <tr>

                        <td
                            colspan="4"
                            class="text-center py-5 text-secondary"
                        >

                            <i
                                class="bi bi-people fs-2 d-block mb-2"
                            ></i>

                            No hay usuarios registrados.

                        </td>

                    </tr>

                @endforelse


                <tr
                    id="sinResultadosUsuarios"
                    class="sin-resultados"
                >

                    <td
                        colspan="4"
                        class="text-center py-5 text-secondary"
                    >

                        <i
                            class="bi bi-search fs-2 d-block mb-2"
                        ></i>

                        No se encontraron usuarios.

                    </td>

                </tr>

            </tbody>

        </table>

    </div>

</div>




@foreach($usuarios as $usuario)


    @if(
        $usuario->id_usuario !=
        session('id_usuario')
    )


        <div
            class="modal fade"
            id="rolUsuario{{ $usuario->id_usuario }}"
            tabindex="-1"
            aria-hidden="true"
        >

            <div class="modal-dialog modal-dialog-centered">


                <form
                    method="POST"
                    action="{{ route(
                        'usuarios.update',
                        $usuario->id_usuario
                    ) }}"
                    class="modal-content formulario-rol"
                >

                    @csrf

                    @method('PUT')


                    <div class="modal-header">

                        <h5 class="modal-title">

                            <i
                                class="bi bi-person-gear me-2"
                            ></i>

                            Asignar rol

                        </h5>


                        <button
                            type="button"
                            class="btn-close"
                            data-bs-dismiss="modal"
                        ></button>

                    </div>



                    <div class="modal-body">


                        <div
                            class="border rounded-3 p-3 mb-4 bg-light"
                        >

                            <div class="fw-semibold">

                                {{ $usuario->nombre }}

                            </div>


                            <div class="text-secondary small">

                                {{ $usuario->correo }}

                            </div>


                            <div class="mt-2">

                                Rol actual:

                                <strong>
                                    {{ $usuario->rol }}
                                </strong>

                            </div>

                        </div>



                        <div class="mb-3">

                            <label
                                class="form-label fw-semibold"
                            >

                                Nuevo rol

                            </label>


                            <select
                                name="id_rol"
                                class="form-select selector-rol"
                                required
                            >

                                @foreach($roles as $rol)

                                    <option
                                        value="{{ $rol->id_rol }}"
                                        @selected(
                                            $usuario->id_rol ==
                                            $rol->id_rol
                                        )
                                    >

                                        {{ $rol->nombre }}

                                    </option>

                                @endforeach

                            </select>

                        </div>



                        <div
                            class="mb-3 campo-empleado"
                        >

                            <label
                                class="form-label fw-semibold"
                            >

                                Empleado relacionado

                            </label>


                            <select
                                name="id_empleado"
                                class="form-select selector-empleado"
                            >

                                <option value="">

                                    Selecciona un empleado

                                </option>


                                @foreach(
                                    $empleados
                                    as $empleado
                                )

                                    @php

                                        $usuarioAsignado =
                                            $empleadosAsignados[
                                                $empleado->id_empleado
                                            ]
                                            ?? null;

                                        $disponible =
                                            !$usuarioAsignado ||
                                            $usuarioAsignado ==
                                            $usuario->id_usuario;

                                    @endphp


                                    @if($disponible)

                                        <option
                                            value="{{ $empleado->id_empleado }}"
                                            @selected(
                                                $usuario->id_empleado ==
                                                $empleado->id_empleado
                                            )
                                        >

                                            {{ $empleado->nombre }}

                                            {{ $empleado->apellido_paterno }}

                                            {{ $empleado->apellido_materno }}

                                        </option>

                                    @endif

                                @endforeach

                            </select>


                            <small class="text-secondary">

                                Solo es necesario para
                                Empleado o Encargado de productos.

                            </small>

                        </div>



                        <div
                            class="alert alert-info aviso-empleado mb-0"
                        >

                            <i
                                class="bi bi-info-circle me-1"
                            ></i>

                            Este usuario se relacionará con
                            un empleado existente para poder
                            realizar las operaciones correspondientes
                            a su rol.

                        </div>

                    </div>



                    <div class="modal-footer">

                        <button
                            type="button"
                            class="btn btn-outline-secondary"
                            data-bs-dismiss="modal"
                        >

                            Cancelar

                        </button>


                        <button
                            type="submit"
                            class="btn btn-primary"
                        >

                            <i
                                class="bi bi-check-lg me-1"
                            ></i>

                            Guardar rol

                        </button>

                    </div>

                </form>

            </div>

        </div>


    @endif


@endforeach




<script>

document.addEventListener(
    'DOMContentLoaded',
    function () {


        /*
        |--------------------------------------------------------------------------
        | Buscador de usuarios
        |--------------------------------------------------------------------------
        */

        const buscador =
            document.getElementById(
                'buscarUsuario'
            );

        const limpiar =
            document.getElementById(
                'limpiarBusquedaUsuario'
            );

        const filas =
            document.querySelectorAll(
                '.fila-usuario'
            );

        const sinResultados =
            document.getElementById(
                'sinResultadosUsuarios'
            );


        function filtrarUsuarios() {

            const texto =
                buscador.value
                    .toLocaleLowerCase(
                        'es-MX'
                    )
                    .trim();

            let visibles = 0;


            filas.forEach(
                function (fila) {

                    const contenido =
                        fila.dataset.busqueda
                        || '';

                    const mostrar =
                        contenido.includes(
                            texto
                        );


                    fila.style.display =
                        mostrar
                            ? ''
                            : 'none';


                    if (mostrar) {
                        visibles++;
                    }
                }
            );


            if (sinResultados) {

                sinResultados.style.display =
                    visibles === 0
                        ? 'table-row'
                        : 'none';
            }
        }


        if (buscador) {

            buscador.addEventListener(
                'input',
                filtrarUsuarios
            );

        }


        if (limpiar) {

            limpiar.addEventListener(
                'click',
                function () {

                    buscador.value = '';

                    filtrarUsuarios();

                    buscador.focus();
                }
            );

        }



        /*
        |--------------------------------------------------------------------------
        | Mostrar empleado solo para roles 2 y 3
        |--------------------------------------------------------------------------
        */

        document
            .querySelectorAll(
                '.formulario-rol'
            )
            .forEach(
                function (formulario) {

                    const rol =
                        formulario
                            .querySelector(
                                '.selector-rol'
                            );

                    const campoEmpleado =
                        formulario
                            .querySelector(
                                '.campo-empleado'
                            );

                    const empleado =
                        formulario
                            .querySelector(
                                '.selector-empleado'
                            );

                    const aviso =
                        formulario
                            .querySelector(
                                '.aviso-empleado'
                            );


                    function revisarRol() {

                        const idRol =
                            Number(
                                rol.value
                            );

                        const necesitaEmpleado =
                            idRol === 2 ||
                            idRol === 3;


                        if (necesitaEmpleado) {

                            campoEmpleado.style.display =
                                'block';

                            aviso.style.display =
                                'block';

                            empleado.disabled =
                                false;

                            empleado.required =
                                true;

                        } else {

                            campoEmpleado.style.display =
                                'none';

                            aviso.style.display =
                                'none';

                            empleado.disabled =
                                true;

                            empleado.required =
                                false;
                        }
                    }


                    rol.addEventListener(
                        'change',
                        revisarRol
                    );


                    revisarRol();
                }
            );

    }
);

</script>


@endsection