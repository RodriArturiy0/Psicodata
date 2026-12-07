<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureCanRegisterAtenciones
{
    /**
     * Restringe el registro de notas de entrevista, intervenciones y captura móvil en aula
     * con exclusividad para las especialistas con rol PSICOPEDAGOGIA.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();

        if (!$user || !$user->puedeRegistrarAtenciones()) {
            if ($request->expectsJson()) {
                return response()->json([
                    'error' => 'Acceso Clínico Restringido',
                    'mensaje' => 'Únicamente el personal de Psicopedagogía está facultado para registrar notas clínicas e intervenciones en aula.'
                ], 403);
            }

            return response()->view('errors.403', [
                'motivo' => 'El registro de intervenciones clínicas, entrevistas y observaciones en Modo Aula está reservado exclusivamente para el rol PSICOPEDAGOGIA. Su rol actual (' . ($user->rol ?? 'N/A') . ') no puede redactar bitácoras clínicas.'
            ], 403);
        }

        return $next($request);
    }
}
