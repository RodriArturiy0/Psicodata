<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ExpedienteCiclo extends Model
{
    use SoftDeletes;

    protected $table = 'expedientes_ciclo';
    protected $fillable = [
        'alumno_id', 'ciclo_id', 'grado_grupo', 'docente_titular',
        'canalizado_por', 'fecha_ingreso_programa',
        'diagnostico', 'area_atencion', 'tiene_valoracion_fisica', 'tratamiento_farmacologico',
        'detalle_farmaco', 'requiere_adecuaciones', 'detalle_adecuaciones', 'compromisos_familia',
        'especialista_externo', 'prioridad', 'estado_ciclo'
    ];

    protected $casts = [
        'fecha_ingreso_programa' => 'date',
        'tiene_valoracion_fisica' => 'boolean',
        'tratamiento_farmacologico' => 'boolean',
        'requiere_adecuaciones' => 'boolean',
    ];

    public function alumno()
    {
        return $this->belongsTo(Alumno::class, 'alumno_id');
    }

    public function ciclo()
    {
        return $this->belongsTo(CicloEscolar::class, 'ciclo_id');
    }

    public function atenciones()
    {
        return $this->hasMany(AtencionEvento::class, 'expediente_ciclo_id')->orderBy('fecha_hora', 'desc');
    }
}
