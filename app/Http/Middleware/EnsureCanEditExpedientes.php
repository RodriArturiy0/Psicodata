<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureCanEditExpedientes
{
    /**
     * Restringe la creación, edición y gestión de bajas/reactivaciones de expedientes
     * exclusivamente a PSICOPEDAGOGIA y ADMIN (DIRECCION opera en modo solo lectura).
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();

        if (!$user || !$user->puedeEditarExpedientes()) {
            if ($request->expectsJson()) {
                return response()->json([
                    'error' => 'Permisos Insuficientes',
                    'mensaje' => 'Su rol no cuenta con permisos de escritura o modificación sobre expedientes clínicos.'
                ], 403);
            }

            return response()->view('errors.403', [
                'motivo' => 'Su cuenta (' . ($user->name ?? 'Usuario') . ') con rol ' . ($user->rol ?? 'N/A') . ' tiene acceso únicamente de consulta. La creación, edición y gestión de bajas de expedientes clínicos está restringida a Psicopedagogía y Administración.'
            ], 403);
        }

        return $next($request);
    }
}
