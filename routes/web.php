<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AlumnoController;
use App\Http\Controllers\AtencionController;
use App\Http\Controllers\CicloController;
use App\Http\Controllers\BackupController;
use App\Http\Controllers\AuthController;

// Autenticación Pública
Route::get('login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('login', [AuthController::class, 'login'])->name('login.post');
Route::post('logout', [AuthController::class, 'logout'])->name('logout');

// Rutas Protegidas: Al ingresar al servidor, los usuarios no autenticados van directo al Login
Route::middleware(['auth'])->group(function () {
    // Dashboard y Cierres Mensuales
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Módulos Protegidos: Restringidos a Psicopedagogía, Dirección y Admin (Bloqueo estricto 403 a Docentes)
    Route::middleware(['can.expedientes'])->group(function () {
        // Reporte mensual de Dirección (Lectura / Impresión)
        Route::get('/dashboard/imprimir', [DashboardController::class, 'imprimirReporteMensual'])->name('dashboard.imprimir');

        // Alumnos y Expedientes — Escritura y Gestión (Solo PSICOPEDAGOGIA y ADMIN; sin DELETE físico por RN-02)
        // Nota: /alumnos/create se registra antes de /alumnos/{id} para evitar colisión de parámetros.
        Route::middleware(['can.editar.expedientes'])->group(function () {
            Route::get('alumnos/create', [AlumnoController::class, 'create'])->name('alumnos.create');
            Route::post('alumnos', [AlumnoController::class, 'store'])->name('alumnos.store');
            Route::get('alumnos/{id}/edit', [AlumnoController::class, 'edit'])->name('alumnos.edit');
            Route::match(['put', 'patch'], 'alumnos/{id}', [AlumnoController::class, 'update'])->name('alumnos.update');
            Route::patch('alumnos/{id}/baja', [AlumnoController::class, 'darDeBaja'])->name('alumnos.baja');
            Route::patch('alumnos/{id}/reactivar', [AlumnoController::class, 'reactivar'])->name('alumnos.reactivar');
        });

        // Alumnos y Expedientes — Consulta e Impresión (PSICOPEDAGOGIA, DIRECCION, ADMIN)
        Route::get('alumnos', [AlumnoController::class, 'index'])->name('alumnos.index');
        Route::get('alumnos/{id}', [AlumnoController::class, 'show'])->name('alumnos.show');
        Route::get('alumnos/{id}/imprimir', [AlumnoController::class, 'imprimirExpediente'])->name('alumnos.imprimir');

        // Intervenciones Clínicas y Modo Aula Móvil (Exclusivo PSICOPEDAGOGIA)
        Route::middleware(['can.registrar.atenciones'])->group(function () {
            Route::get('atenciones/registrar', [AtencionController::class, 'create'])->name('atenciones.create');
            Route::post('atenciones', [AtencionController::class, 'store'])->name('atenciones.store');
            Route::get('aula/observacion', [AtencionController::class, 'createMovilAula'])->name('atenciones.movil.aula');
            Route::post('aula/observacion', [AtencionController::class, 'storeMovilAula'])->name('atenciones.movil.store');
        });

        // Ciclos Escolares — Consulta (PSICOPEDAGOGIA, DIRECCION, ADMIN)
        Route::get('ciclos', [CicloController::class, 'index'])->name('ciclos.index');

        // Transición y Cierre de Ciclo Escolar ("Brincado") — Solo PSICOPEDAGOGIA y ADMIN
        Route::middleware(['can.gestionar.ciclos'])->group(function () {
            Route::get('ciclos/transicion', [CicloController::class, 'transicionForm'])->name('ciclos.transicion');
            Route::post('ciclos/transicion', [CicloController::class, 'ejecutarTransicion'])->name('ciclos.transicion.store');
        });

        // Rutinas de Respaldo Local (Copias de Seguridad SQL) — Solo PSICOPEDAGOGIA y ADMIN
        Route::middleware(['can.respaldos'])->group(function () {
            Route::get('respaldos', [BackupController::class, 'index'])->name('respaldos.index');
            Route::post('respaldos', [BackupController::class, 'crear'])->name('respaldos.crear');
            Route::get('respaldos/descargar/{archivo}', [BackupController::class, 'descargar'])->name('respaldos.descargar');
            Route::delete('respaldos/{archivo}', [BackupController::class, 'eliminar'])->name('respaldos.eliminar');
        });
    });
});
