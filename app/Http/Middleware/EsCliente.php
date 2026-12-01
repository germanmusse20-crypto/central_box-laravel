<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EsCliente
{
    /**
     * Verifica que el usuario autenticado tenga rol de Cliente.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!$request->user() || strtolower((string) $request->user()->rol) !== 'cliente') {
            abort(403, 'Acceso denegado: esta sección es exclusiva para clientes de Central Box.');
        }

        return $next($request);
    }
}