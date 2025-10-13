<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MegaEvento extends Model
{
    protected $table = 'mega_eventos';
    protected $primaryKey = 'id';
    public $timestamps = true;

    protected $fillable = [
        'ong_id', // organizadora principal (opcional)
        'titulo',
        'descripcion',
        'fecha_inicio',
        'fecha_fin',
        'fecha_limite_inscripcion',
        'ubicacion',
        'categoria',
        'capacidad_maxima',
        'estado', // borrador | publicado | cancelado
        'requiere_aprobacion',
        'certificacion_disponible',
        'es_publico',
        'imagenes', // JSON opcional
    ];

    protected $casts = [
        'fecha_inicio'             => 'datetime',
        'fecha_fin'                => 'datetime',
        'fecha_limite_inscripcion' => 'datetime',
        'requiere_aprobacion'      => 'boolean',
        'certificacion_disponible' => 'boolean',
        'es_publico'               => 'boolean',
        'imagenes'                 => 'array',
    ];

    // Relación con ONGs organizadoras (pivot)
    public function organizadoras()
    {
        return $this->belongsToMany(
            Usuario::class, // usa tu modelo de usuario/ONG
            'mega_evento_ongs_organizadoras',
            'mega_evento_id',
            'ong_id',
            'id',
            'id_usuario'
        )->withTimestamps();
    }

    // “Pivots” simples
    public function objetivos()   { return $this->hasMany(MegaEventoObjetivo::class, 'mega_evento_id'); }
    public function resultados()  { return $this->hasMany(MegaEventoResultado::class, 'mega_evento_id'); }
    public function tags()        { return $this->hasMany(MegaEventoTag::class,       'mega_evento_id'); }

    // Helpers
    public function getImagenPrincipalAttribute()
    {
        $imgs = $this->imagenes ?? [];
        return is_array($imgs) && count($imgs) ? $imgs[0] : null;
    }
}

// Modelos “inline” para los pivots simples (si no los tenías):
class MegaEventoObjetivo extends Model
{
    protected $table = 'mega_evento_objetivos';
    protected $fillable = ['mega_evento_id','texto'];
    public $timestamps = true;
}

class MegaEventoResultado extends Model
{
    protected $table = 'mega_evento_resultados';
    protected $fillable = ['mega_evento_id','texto'];
    public $timestamps = true;
}

class MegaEventoTag extends Model
{
    protected $table = 'mega_evento_tags';
    protected $fillable = ['mega_evento_id','tag'];
    public $timestamps = true;
}
