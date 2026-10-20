<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    public function formulario()
    {
        return view('login');
    }

    public function ingresar(Request $request)
    {
        $request->validate([
            'correo' => 'required|email',
            'password' => 'required'
        ]);

        $usuario = DB::table('usuarios')
            ->where('correo', $request->correo)
            ->first();

        if (!$usuario || !Hash::check($request->password, $usuario->password)) {
            return back()
                ->with('error', 'Correo o contraseña incorrectos.')
                ->withInput();
        }

        $rol = DB::table('roles')
            ->where('id_rol', $usuario->id_rol)
            ->first();

        $permisos = DB::table('rol_permiso')
            ->join(
                'permisos',
                'rol_permiso.id_permiso',
                '=',
                'permisos.id_permiso'
            )
            ->where('rol_permiso.id_rol', $usuario->id_rol)
            ->select(
                'permisos.modulo',
                'permisos.accion'
            )
            ->get()
            ->map(function ($permiso) {
                return $permiso->modulo . '.' . $permiso->accion;
            })
            ->toArray();

        session([
            'id_usuario' => $usuario->id_usuario,
            'nombre_usuario' => $usuario->nombre,
            'correo_usuario' => $usuario->correo,
            'id_rol' => $usuario->id_rol,
            'rol' => $rol->nombre,
            'id_empleado' => $usuario->id_empleado,
            'permisos_usuario' => $permisos
        ]);

        return redirect()->route('dashboard');
    }

    public function salir(Request $request)
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}