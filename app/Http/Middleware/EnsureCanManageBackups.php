<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureCanManageBackups
{
    /**
     * Restringe el acceso al módulo de generación, descarga y eliminación de respaldos SQL
     * exclusivamente a PSICOPEDAGOGIA y ADMIN.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();

        if (!$user || !$user->puedeGenerarRespaldos()) {
            if ($request->expectsJson()) {
                return response()->json([
                    'error' => 'Acceso Restringido a Respaldos',
                    'mensaje' => 'Solo Psicopedagogía y Administración pueden gestionar copias de seguridad SQL.'
                ], 403);
            }

            return response()->view('errors.403', [
                'motivo' => 'La generación, descarga y depuración de respaldos SQL de la base de datos clínica está reservada exclusivamente para Psicopedagogía y Administración.'
            ], 403);
        }

        return $next($request);
    }
}
