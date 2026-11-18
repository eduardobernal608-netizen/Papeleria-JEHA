<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class LoginController extends Controller
{
    public function formulario()
    {
        return view('login');
    }

    public function formularioRegistro()
    {
        return view('registro');
    }

    public function registrar(
        Request $request
    ) {
        $request->merge([
            'nombre' => mb_strtolower(
                trim(
                    $request->nombre
                    ?? ''
                ),
                'UTF-8'
            ),

            'correo' => mb_strtolower(
                trim(
                    $request->correo
                    ?? ''
                ),
                'UTF-8'
            )
        ]);

        $datos = $request->validate(
            [
                'nombre' => [
                    'required',
                    'string',
                    'max:150'
                ],

                'correo' => [
                    'required',
                    'email',
                    'max:150',

                    Rule::unique(
                        'usuarios',
                        'correo'
                    )
                ],

                'password' => [
                    'required',
                    'string',
                    'min:6',
                    'confirmed'
                ]
            ],
            [
                'nombre.required' =>
                    'El nombre es obligatorio.',

                'correo.required' =>
                    'El correo es obligatorio.',

                'correo.email' =>
                    'Escribe un correo válido.',

                'correo.unique' =>
                    'Ese correo ya está registrado.',

                'password.required' =>
                    'La contraseña es obligatoria.',

                'password.min' =>
                    'La contraseña debe tener al menos 6 caracteres.',

                'password.confirmed' =>
                    'Las contraseñas no coinciden.'
            ]
        );

        $rolCliente =
            DB::table('roles')
                ->where(
                    'id_rol',
                    4
                )
                ->first();

        if (!$rolCliente) {

            return back()
                ->with(
                    'error',
                    'No existe el rol Cliente en la base de datos.'
                )
                ->withInput();
        }

        DB::table('usuarios')
            ->insert([
                'nombre' =>
                    $datos['nombre'],

                'correo' =>
                    $datos['correo'],

                'password' =>
                    Hash::make(
                        $datos['password']
                    ),

                'id_rol' => 4,

                'id_empleado' =>
                    null
            ]);

        return redirect()
            ->route('login')
            ->with(
                'ok',
                'Cuenta creada correctamente. Ya puedes iniciar sesión.'
            );
    }

    public function ingresar(
        Request $request
    ) {
        $request->merge([
            'correo' => mb_strtolower(
                trim(
                    $request->correo
                    ?? ''
                ),
                'UTF-8'
            )
        ]);

        $request->validate(
            [
                'correo' => [
                    'required',
                    'email'
                ],

                'password' => [
                    'required'
                ]
            ]
        );

        $usuario =
            DB::table('usuarios')
                ->where(
                    'correo',
                    $request->correo
                )
                ->first();

        if (
            !$usuario ||
            !Hash::check(
                $request->password,
                $usuario->password
            )
        ) {

            return back()
                ->with(
                    'error',
                    'Correo o contraseña incorrectos.'
                )
                ->withInput();
        }

        $rol = DB::table('roles')
            ->where(
                'id_rol',
                $usuario->id_rol
            )
            ->first();

        if (!$rol) {

            return back()
                ->with(
                    'error',
                    'El usuario no tiene un rol válido.'
                )
                ->withInput();
        }

        $permisos =
            DB::table('rol_permiso')
                ->join(
                    'permisos',
                    'rol_permiso.id_permiso',
                    '=',
                    'permisos.id_permiso'
                )
                ->where(
                    'rol_permiso.id_rol',
                    $usuario->id_rol
                )
                ->select(
                    'permisos.modulo',
                    'permisos.accion'
                )
                ->get()
                ->map(
                    function ($permiso) {

                        return
                            $permiso->modulo .
                            '.' .
                            $permiso->accion;
                    }
                )
                ->toArray();

        $request
            ->session()
            ->regenerate();

        session([
            'id_usuario' =>
                $usuario->id_usuario,

            'nombre_usuario' =>
                $usuario->nombre,

            'correo_usuario' =>
                $usuario->correo,

            'id_rol' =>
                $usuario->id_rol,

            'rol' =>
                $rol->nombre,

            'id_empleado' =>
                $usuario->id_empleado,

            'permisos_usuario' =>
                $permisos
        ]);

        /*
        |--------------------------------------------------------------------------
        | CLIENTE
        |--------------------------------------------------------------------------
        */

        if (
            (int) $usuario->id_rol
            === 4
        ) {

            return redirect()
                ->route(
                    'cliente.inicio'
                );
        }

        /*
        |--------------------------------------------------------------------------
        | ADMINISTRADOR / EMPLEADO / ENCARGADO
        |--------------------------------------------------------------------------
        */

        return redirect()
            ->route(
                'dashboard'
            );
    }

    public function salir(
        Request $request
    ) {
        $request
            ->session()
            ->invalidate();

        $request
            ->session()
            ->regenerateToken();

        return redirect()
            ->route('login');
    }
}