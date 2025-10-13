<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Evento extends Model
{
    protected $table = 'eventos';
    protected $primaryKey = 'id';
    public $timestamps = true;

    protected $fillable = [
        'titulo',
        'descripcion',
        'fecha_inicio',
        'fecha_final',
        'limite_inscripcion',
        'tipo_evento',
        'ong_id',
        'capacidad_max',
        'inscripcion_abierta',
        'estado',
        'lat',
        'lng',
        'locacion',
        'imagenes',
        'imagen_principal',
    ];

    protected $casts = [
        'imagenes'            => 'array',
        'inscripcion_abierta' => 'boolean',
        'fecha_inicio'        => 'datetime',
        'fecha_final'         => 'datetime',
        'limite_inscripcion'  => 'datetime',
        'lat'                 => 'decimal:8',
        'lng'                 => 'decimal:8',
    ];

    public function ong()
    {
        return $this->belongsTo(Usuario::class, 'ong_id', 'id_usuario');
    }

    public function voluntarios()
    {
        return $this->belongsToMany(
            Usuario::class,
            'evento_voluntarios',
            'evento_id',
            'usuario_id'
        )->withTimestamps();
    }

    // Scopes
    public function scopeOwnedBy($q, $ongId){ return $q->where('ong_id', $ongId); }
    public function scopePublicados($q){ return $q->where('estado', 'publicado'); }
    public function scopeActivos($q){ return $q->where('estado', '!=', 'cancelado'); }
    public function scopeFuturos($q){ return $q->where('fecha_inicio', '>', now()); }

    // Accesor
    public function getImagenPrincipalAttribute()
    {
        return (is_array($this->imagenes) && count($this->imagenes)) ? $this->imagenes[0] : null;
    }

    public function inscripcionesAbiertas()
    {
        if (!$this->inscripcion_abierta) return false;
        if ($this->limite_inscripcion && now()->greaterThan($this->limite_inscripcion)) return false;
        if ($this->fecha_inicio && now()->greaterThan($this->fecha_inicio)) return false;
        return true;
    }
}
