@extends('layouts.app')

@section('title', 'Editar usuario')
@section('page-title', 'Editar usuario')

@section('content')

<div class="card p-4">

    <div class="mb-4">

        <h4 class="mb-1">
            Editar usuario
        </h4>

        <p class="text-secondary mb-0">
            Modifica la información de la cuenta.
        </p>

    </div>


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
        action="{{ route(
            'usuarios.update',
            $usuario->id_usuario
        ) }}"
    >

        @csrf
        @method('PUT')


        <div class="row g-3">

            <div class="col-md-6">

                <label class="form-label">
                    Nombre
                </label>

                <input
                    type="text"
                    name="nombre"
                    class="form-control"
                    value="{{ old(
                        'nombre',
                        $usuario->id_empleado
                            ? $usuario->empleado_nombre
                            : $usuario->nombre
                    ) }}"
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
                    value="{{ old(
                        'correo',
                        $usuario->correo
                    ) }}"
                    required
                >

            </div>


            <div
                class="col-md-6 campo-personal-editar"
                style="display:none;"
            >

                <label class="form-label">
                    Apellido paterno
                </label>

                <input
                    type="text"
                    name="apellido_paterno"
                    id="apellidoPaternoEditar"
                    class="form-control"
                    value="{{ old(
                        'apellido_paterno',
                        $usuario->apellido_paterno
                    ) }}"
                >

            </div>


            <div
                class="col-md-6 campo-personal-editar"
                style="display:none;"
            >

                <label class="form-label">
                    Apellido materno
                </label>

                <input
                    type="text"
                    name="apellido_materno"
                    class="form-control"
                    value="{{ old(
                        'apellido_materno',
                        $usuario->apellido_materno
                    ) }}"
                >

            </div>


            <div class="col-md-6">

                <label class="form-label">
                    Nueva contraseña
                </label>

                <input
                    type="password"
                    name="password"
                    class="form-control"
                >

                <small class="text-secondary">
                    Déjala vacía para conservar la contraseña actual.
                </small>

            </div>


            <div class="col-md-6">

                <label class="form-label">
                    Rol
                </label>

                <select
                    name="id_rol"
                    id="rolEditar"
                    class="form-select"
                    required
                >

                    @foreach($roles as $rol)

                        <option
                            value="{{ $rol->id_rol }}"
                            @selected(
                                old(
                                    'id_rol',
                                    $usuario->id_rol
                                ) == $rol->id_rol
                            )
                        >
                            {{ $rol->nombre }}
                        </option>

                    @endforeach

                </select>

            </div>

        </div>


        <div
            id="avisoPersonalEditar"
            class="alert alert-info mt-4"
            style="display:none;"
        >
            <i class="bi bi-info-circle me-1"></i>

            Este usuario está relacionado con un empleado
            de la papelería.
        </div>


        <div class="mt-4 d-flex gap-2">

            <button
                type="submit"
                class="btn btn-primary"
            >
                <i class="bi bi-check-lg"></i>
                Guardar cambios
            </button>


            <a
                href="{{ route('usuarios.index') }}"
                class="btn btn-outline-secondary"
            >
                Cancelar
            </a>

        </div>

    </form>

</div>


<script>

document.addEventListener('DOMContentLoaded', function () {

    const rol =
        document.getElementById('rolEditar');

    const camposPersonal =
        document.querySelectorAll(
            '.campo-personal-editar'
        );

    const apellidoPaterno =
        document.getElementById(
            'apellidoPaternoEditar'
        );

    const aviso =
        document.getElementById(
            'avisoPersonalEditar'
        );


    function revisarRol() {

        const idRol =
            Number(rol.value);

        const esPersonal =
            idRol === 2 || idRol === 3;


        camposPersonal.forEach(function (campo) {

            campo.style.display =
                esPersonal ? 'block' : 'none';

        });


        aviso.style.display =
            esPersonal ? 'block' : 'none';


        apellidoPaterno.required =
            esPersonal;

    }


    rol.addEventListener(
        'change',
        revisarRol
    );


    revisarRol();

});

</script>

@endsection