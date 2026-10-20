<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PermisoController extends Controller
{
    public function index(Request $request)
    {
        $roles = DB::table('roles')
            ->orderBy('id_rol')
            ->get();

        $idRol = $request->get('rol', 1);

        $rolSeleccionado = DB::table('roles')
            ->where('id_rol', $idRol)
            ->first();

        $permisos = DB::table('permisos')
            ->orderBy('id_permiso')
            ->get();

        $permisosRol = DB::table('rol_permiso')
            ->where('id_rol', $idRol)
            ->pluck('id_permiso')
            ->toArray();

        $modulos = $permisos->groupBy('modulo');

        return view('permisos.index', compact(
            'roles',
            'rolSeleccionado',
            'modulos',
            'permisosRol',
            'idRol'
        ));
    }

    public function guardar(Request $request)
    {
        $idRol = $request->id_rol;

        DB::table('rol_permiso')
            ->where('id_rol', $idRol)
            ->delete();

        if ($request->has('permisos')) {
            foreach ($request->permisos as $idPermiso) {
                DB::table('rol_permiso')->insert([
                    'id_rol' => $idRol,
                    'id_permiso' => $idPermiso
                ]);
            }
        }

        return redirect()
            ->route('permisos.index', ['rol' => $idRol])
            ->with('success', 'Permisos actualizados correctamente.');
    }
}