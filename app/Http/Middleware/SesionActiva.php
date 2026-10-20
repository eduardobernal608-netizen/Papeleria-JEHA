<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SesionActiva
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!session()->has('id_usuario')) {
            return redirect()->route('login');
        }

        return $next($request);
    }
}