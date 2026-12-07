<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureCanManageCiclos
{
    /**
     * Restringe la ejecución de la transición anual de ciclo escolar ("Brincado")
     * exclusivamente a PSICOPEDAGOGIA y ADMIN.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();

        if (!$user || !$user->puedeGestionarCiclos()) {
            if ($request->expectsJson()) {
                return response()->json([
                    'error' => 'Operación Administrativa Restringida',
                    'mensaje' => 'Solo Psicopedagogía y Administración pueden ejecutar la transición de ciclo escolar.'
                ], 403);
            }

            return response()->view('errors.403', [
                'motivo' => 'La ejecución del proceso de cierre y transición de ciclo escolar ("Brincado de Grado") requiere privilegios de Psicopedagogía o Administración. Su rol (' . ($user->rol ?? 'N/A') . ') solo dispone de acceso de consulta.'
            ], 403);
        }

        return $next($request);
    }
}
