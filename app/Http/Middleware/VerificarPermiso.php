<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class VerificarPermiso
{
    public function handle(Request $request, Closure $next, string $accion): Response
    {
        if (!session()->has('id_usuario')) {
            return redirect()->route('login');
        }

        $idRol = session('id_rol');

        if ($idRol == 1) {
            return $next($request);
        }

        $modulo = $request->route('modulo');

        if (!$modulo) {
            abort(403, 'No tienes permiso para realizar esta acción.');
        }

        $tienePermiso = DB::table('rol_permiso')
            ->join('permisos', 'rol_permiso.id_permiso', '=', 'permisos.id_permiso')
            ->where('rol_permiso.id_rol', $idRol)
            ->where('permisos.modulo', $modulo)
            ->where('permisos.accion', $accion)
            ->exists();

        if (!$tienePermiso) {
            abort(403, 'No tienes permiso para realizar esta acción.');
        }

        return $next($request);
    }
}