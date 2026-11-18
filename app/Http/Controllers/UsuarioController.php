<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class UsuarioController extends Controller
{
    private function soloAdministrador()
    {
        if ((int) session('id_rol') !== 1) {
            abort(
                403,
                'Solo el administrador puede administrar usuarios.'
            );
        }
    }

    public function index()
    {
        $this->soloAdministrador();

        $usuarios = DB::table('usuarios')
            ->join(
                'roles',
                'usuarios.id_rol',
                '=',
                'roles.id_rol'
            )
            ->leftJoin(
                'empleados',
                'usuarios.id_empleado',
                '=',
                'empleados.id_empleado'
            )
            ->select(
                'usuarios.id_usuario',
                'usuarios.nombre',
                'usuarios.correo',
                'usuarios.id_rol',
                'usuarios.id_empleado',
                'roles.nombre as rol',
                'empleados.nombre as empleado_nombre',
                'empleados.apellido_paterno',
                'empleados.apellido_materno'
            )
            ->orderBy('usuarios.nombre')
            ->get();

        $roles = DB::table('roles')
            ->orderBy('id_rol')
            ->get();

        $empleados = DB::table('empleados')
            ->orderBy('nombre')
            ->orderBy('apellido_paterno')
            ->get();

        $empleadosAsignados = DB::table('usuarios')
            ->whereNotNull('id_empleado')
            ->pluck(
                'id_usuario',
                'id_empleado'
            )
            ->toArray();

        return view(
            'usuarios.index',
            compact(
                'usuarios',
                'roles',
                'empleados',
                'empleadosAsignados'
            )
        );
    }

    public function update(
        Request $request,
        $id
    ) {
        $this->soloAdministrador();

        $usuario = DB::table('usuarios')
            ->where('id_usuario', $id)
            ->first();

        if (!$usuario) {
            abort(404);
        }

        /*
        |--------------------------------------------------------------------------
        | No permitir que el administrador cambie su propio rol
        |--------------------------------------------------------------------------
        */

        if (
            (int) $usuario->id_usuario ===
            (int) session('id_usuario')
        ) {
            return redirect()
                ->route('usuarios.index')
                ->with(
                    'error',
                    'No puedes cambiar el rol de tu propia cuenta.'
                );
        }

        $request->validate(
            [
                'id_rol' => [
                    'required',
                    'integer',
                    'exists:roles,id_rol'
                ]
            ],
            [
                'id_rol.required' =>
                    'Debes seleccionar un rol.',

                'id_rol.exists' =>
                    'El rol seleccionado no es válido.'
            ]
        );

        $idRol = (int) $request->id_rol;

        /*
        |--------------------------------------------------------------------------
        | Roles que necesitan empleado relacionado
        |--------------------------------------------------------------------------
        |
        | 2 = Empleado
        | 3 = Encargado de productos
        |
        */

        $necesitaEmpleado = in_array(
            $idRol,
            [2, 3]
        );

        $idEmpleado = null;

        if ($necesitaEmpleado) {

            $request->validate(
                [
                    'id_empleado' => [
                        'required',
                        'integer',
                        'exists:empleados,id_empleado',

                        Rule::unique(
                            'usuarios',
                            'id_empleado'
                        )->ignore(
                            $usuario->id_usuario,
                            'id_usuario'
                        )
                    ]
                ],
                [
                    'id_empleado.required' =>
                        'Debes relacionar el usuario con un empleado.',

                    'id_empleado.exists' =>
                        'El empleado seleccionado no existe.',

                    'id_empleado.unique' =>
                        'Ese empleado ya está relacionado con otra cuenta.'
                ]
            );

            $idEmpleado =
                (int) $request->id_empleado;
        }

        DB::table('usuarios')
            ->where(
                'id_usuario',
                $usuario->id_usuario
            )
            ->update([
                'id_rol' => $idRol,
                'id_empleado' => $idEmpleado
            ]);

        $rol = DB::table('roles')
            ->where(
                'id_rol',
                $idRol
            )
            ->value('nombre');

        return redirect()
            ->route('usuarios.index')
            ->with(
                'success',
                'Rol actualizado correctamente a ' .
                $rol .
                '.'
            );
    }
}