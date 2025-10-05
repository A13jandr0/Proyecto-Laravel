<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Evento extends Model
{
    protected $table = 'eventos'; // tu tabla existente
    protected $fillable = [
        'titulo','descripcion',
        'fecha_inicio','fecha_fin',
        'tipo_evento','capacidad_maxima',
        'estado','fecha_limite_inscripcion',
        'inscripcion_abierta',
        'lat','lng','locacion',
        'creado_por',
    ];

    public $timestamps = true; // si tu tabla tiene created_at/updated_at
}
