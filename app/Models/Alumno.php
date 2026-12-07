<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Alumno extends Model
{
    use SoftDeletes;

    protected $table = 'alumnos';
    protected $fillable = [
        'nombre_completo', 'curp', 'fecha_nacimiento', 
        'tutor_nombre', 'tutor_telefono', 'estatus_general'
    ];

    protected $casts = [
        'fecha_nacimiento' => 'date',
    ];

    public function expedientes()
    {
        return $this->hasMany(ExpedienteCiclo::class, 'alumno_id');
    }
}
