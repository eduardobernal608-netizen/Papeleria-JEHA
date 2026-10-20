<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UsuarioController extends Controller
{
    private function soloAdministrador()
    {
        if ((int) session('id_rol') !== 1) {
            abort(403, 'Solo el administrador puede administrar usuarios.');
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
            ->orderBy('usuarios.id_usuario')
            ->get();

        $roles = DB::table('roles')
            ->orderBy('id_rol')
            ->get();

        $empleados = DB::table('empleados')
            ->whereNotIn(
                'id_empleado',
                DB::table('usuarios')
                    ->whereNotNull('id_empleado')
                    ->pluck('id_empleado')
            )
            ->orderBy('nombre')
            ->get();

        return view(
            'usuarios.index',
            compact(
                'usuarios',
                'roles',
                'empleados'
            )
        );
    }

    public function store(Request $request)
    {
        $this->soloAdministrador();

        $request->validate([
            'nombre' => [
                'required',
                'string',
                'max:100'
            ],

            'correo' => [
                'required',
                'email',
                'max:100',
                'unique:usuarios,correo'
            ],

            'password' => [
                'required',
                'string',
                'min:6'
            ],

            'id_rol' => [
                'required',
                'integer',
                'exists:roles,id_rol'
            ]
        ]);

        $idRol = (int) $request->id_rol;

        $esEmpleado = in_array(
            $idRol,
            [2, 3]
        );

        $idEmpleado = null;

        if ($esEmpleado) {

            $request->validate([
                'id_empleado' => [
                    'required',
                    'integer',
                    'exists:empleados,id_empleado',
                    'unique:usuarios,id_empleado'
                ]
            ]);

            $idEmpleado =
                (int) $request->id_empleado;
        }

        DB::table('usuarios')->insert([
            'nombre' => trim($request->nombre),
            'correo' => trim($request->correo),

            'password' => Hash::make(
                $request->password
            ),

            'id_rol' => $idRol,
            'id_empleado' => $idEmpleado
        ]);

        return redirect()
            ->route('usuarios.index')
            ->with(
                'success',
                'Usuario creado correctamente.'
            );
    }

    public function edit($id)
    {
        $this->soloAdministrador();

        $usuario = DB::table('usuarios')
            ->where('id_usuario', $id)
            ->first();

        if (!$usuario) {
            abort(404);
        }

        $roles = DB::table('roles')
            ->orderBy('id_rol')
            ->get();

        $empleados = DB::table('empleados')
            ->where(function ($consulta) use ($usuario) {

                $consulta->whereNotIn(
                    'id_empleado',
                    DB::table('usuarios')
                        ->whereNotNull('id_empleado')
                        ->where(
                            'id_usuario',
                            '!=',
                            $usuario->id_usuario
                        )
                        ->pluck('id_empleado')
                );

                if ($usuario->id_empleado) {
                    $consulta->orWhere(
                        'id_empleado',
                        $usuario->id_empleado
                    );
                }
            })
            ->orderBy('nombre')
            ->get();

        return view(
            'usuarios.edit',
            compact(
                'usuario',
                'roles',
                'empleados'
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

        $request->validate([
            'nombre' => [
                'required',
                'string',
                'max:100'
            ],

            'correo' => [
                'required',
                'email',
                'max:100',

                Rule::unique(
                    'usuarios',
                    'correo'
                )->ignore(
                    $id,
                    'id_usuario'
                )
            ],

            'password' => [
                'nullable',
                'string',
                'min:6'
            ],

            'id_rol' => [
                'required',
                'integer',
                'exists:roles,id_rol'
            ]
        ]);

        $idRol = (int) $request->id_rol;

        $esEmpleado = in_array(
            $idRol,
            [2, 3]
        );

        $idEmpleado = null;

        if ($esEmpleado) {

            $request->validate([
                'id_empleado' => [
                    'required',
                    'integer',
                    'exists:empleados,id_empleado',

                    Rule::unique(
                        'usuarios',
                        'id_empleado'
                    )->ignore(
                        $id,
                        'id_usuario'
                    )
                ]
            ]);

            $idEmpleado =
                (int) $request->id_empleado;
        }

        $datos = [
            'nombre' => trim($request->nombre),
            'correo' => trim($request->correo),
            'id_rol' => $idRol,
            'id_empleado' => $idEmpleado
        ];

        if ($request->filled('password')) {

            $datos['password'] =
                Hash::make(
                    $request->password
                );
        }

        DB::table('usuarios')
            ->where('id_usuario', $id)
            ->update($datos);

        return redirect()
            ->route('usuarios.index')
            ->with(
                'success',
                'Usuario actualizado correctamente.'
            );
    }

    public function destroy($id)
    {
        $this->soloAdministrador();

        if (
            (int) $id ===
            (int) session('id_usuario')
        ) {
            return redirect()
                ->route('usuarios.index')
                ->with(
                    'error',
                    'No puedes eliminar tu propia cuenta.'
                );
        }

        DB::table('usuarios')
            ->where('id_usuario', $id)
            ->delete();

        return redirect()
            ->route('usuarios.index')
            ->with(
                'success',
                'Usuario eliminado correctamente.'
            );
    }
}