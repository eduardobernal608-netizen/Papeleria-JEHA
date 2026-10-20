@extends('layouts.app')

@section('title', 'Usuarios')
@section('page-title', 'Administración de usuarios')

@section('content')

<div class="card p-4 mb-4">

    <h4 class="mb-1">
        Nuevo usuario
    </h4>

    <p class="text-secondary mb-4">
        Registra una nueva cuenta y asigna su rol dentro del sistema.
    </p>

    @if($errors->any())

        <div class="alert alert-danger">
            <ul class="mb-0">

                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach

            </ul>
        </div>

    @endif


    <form
        method="POST"
        action="{{ route('usuarios.store') }}"
    >

        @csrf

        <div class="row g-3">

            <div class="col-md-6">

                <label class="form-label">
                    Nombre de usuario
                </label>

                <input
                    type="text"
                    name="nombre"
                    class="form-control"
                    value="{{ old('nombre') }}"
                    required
                >

            </div>


            <div class="col-md-6">

                <label class="form-label">
                    Correo
                </label>

                <input
                    type="email"
                    name="correo"
                    class="form-control"
                    value="{{ old('correo') }}"
                    required
                >

            </div>


            <div class="col-md-6">

                <label class="form-label">
                    Contraseña
                </label>

                <input
                    type="password"
                    name="password"
                    class="form-control"
                    required
                >

            </div>


            <div class="col-md-6">

                <label class="form-label">
                    Rol
                </label>

                <select
                    name="id_rol"
                    id="rolNuevo"
                    class="form-select"
                    required
                >

                    <option value="">
                        Selecciona un rol
                    </option>

                    @foreach($roles as $rol)

                        <option
                            value="{{ $rol->id_rol }}"
                            @selected(
                                old('id_rol') == $rol->id_rol
                            )
                        >
                            {{ $rol->nombre }}
                        </option>

                    @endforeach

                </select>

            </div>


            <div
                class="col-md-12"
                id="campoEmpleado"
                style="display:none;"
            >

                <label class="form-label">
                    Empleado relacionado
                </label>

                <select
                    name="id_empleado"
                    id="idEmpleado"
                    class="form-select"
                >

                    <option value="">
                        Selecciona un empleado
                    </option>

                    @foreach($empleados as $empleado)

                        <option
                            value="{{ $empleado->id_empleado }}"
                            @selected(
                                old('id_empleado') == $empleado->id_empleado
                            )
                        >
                            {{ $empleado->nombre }}
                            {{ $empleado->apellido_paterno }}
                            {{ $empleado->apellido_materno }}
                        </option>

                    @endforeach

                </select>


                <small class="text-secondary">
                    Solo aparecen empleados que todavía no tienen una cuenta de usuario.
                </small>

            </div>

        </div>


        <div
            id="avisoEmpleado"
            class="alert alert-info mt-4"
            style="display:none;"
        >

            <i class="bi bi-info-circle me-1"></i>

            Este usuario se relacionará con un empleado existente.
            No se creará otro registro en empleados.

        </div>


        <div class="mt-4">

            <button
                type="submit"
                class="btn btn-gold"
            >

                <i class="bi bi-person-plus"></i>

                Crear usuario

            </button>

        </div>

    </form>

</div>



<div class="card p-4">

    <h4 class="mb-4">
        Usuarios registrados
    </h4>


    <div class="table-responsive">

        <table class="table align-middle">

            <thead>

                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Correo</th>
                    <th>Rol</th>
                    <th>Empleado relacionado</th>
                    <th>Acciones</th>
                </tr>

            </thead>


            <tbody>

                @forelse($usuarios as $usuario)

                    <tr>

                        <td>
                            {{ $usuario->id_usuario }}
                        </td>


                        <td>
                            {{ $usuario->nombre }}
                        </td>


                        <td>
                            {{ $usuario->correo }}
                        </td>


                        <td>

                            <span class="badge bg-secondary">
                                {{ $usuario->rol }}
                            </span>

                        </td>


                        <td>

                            @if($usuario->id_empleado)

                                {{ $usuario->empleado_nombre }}
                                {{ $usuario->apellido_paterno }}
                                {{ $usuario->apellido_materno }}

                            @else

                                <span class="text-secondary">
                                    No aplica
                                </span>

                            @endif

                        </td>


                        <td class="text-nowrap">

                            <a
                                href="{{ route(
                                    'usuarios.edit',
                                    $usuario->id_usuario
                                ) }}"
                                class="btn btn-sm btn-outline-secondary"
                            >

                                <i class="bi bi-pencil-square"></i>

                                Editar

                            </a>


                            @if(
                                $usuario->id_usuario !=
                                session('id_usuario')
                            )

                                <form
                                    method="POST"
                                    action="{{ route(
                                        'usuarios.destroy',
                                        $usuario->id_usuario
                                    ) }}"
                                    class="d-inline"
                                    onsubmit="return confirm('¿Eliminar este usuario?');"
                                >

                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="btn btn-sm btn-outline-danger"
                                    >

                                        <i class="bi bi-trash3"></i>

                                        Eliminar

                                    </button>

                                </form>

                            @endif

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td
                            colspan="6"
                            class="text-center py-4"
                        >
                            No hay usuarios registrados.
                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>



<script>

document.addEventListener(
    'DOMContentLoaded',
    function () {

        const rol =
            document.getElementById('rolNuevo');

        const campoEmpleado =
            document.getElementById('campoEmpleado');

        const idEmpleado =
            document.getElementById('idEmpleado');

        const aviso =
            document.getElementById('avisoEmpleado');


        function revisarRol() {

            const idRol =
                Number(rol.value);

            const necesitaEmpleado =
                idRol === 2 || idRol === 3;


            if (necesitaEmpleado) {

                campoEmpleado.style.display =
                    'block';

                aviso.style.display =
                    'block';

                idEmpleado.required =
                    true;

                idEmpleado.disabled =
                    false;

            } else {

                campoEmpleado.style.display =
                    'none';

                aviso.style.display =
                    'none';

                idEmpleado.required =
                    false;

                idEmpleado.disabled =
                    true;

                idEmpleado.value =
                    '';

            }

        }


        rol.addEventListener(
            'change',
            revisarRol
        );


        revisarRol();

    }
);

</script>

@endsection