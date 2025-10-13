<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Notifications\Notifiable;

class Usuario extends Authenticatable
{
    use HasApiTokens, Notifiable;

    protected $table = 'usuarios';
    protected $primaryKey = 'id_usuario';
    public $timestamps = true;

    protected $fillable = [
        'nombre_usuario',
        'correo_electronico',
        'contrasena',
        'tipo_usuario',
        'activo',
        'avatar',
        'banner',
        'preferencias',
        'ultimo_acceso',
    ];

    protected $hidden = [
        'contrasena',
        'remember_token',
    ];

    // Laravel espera "password"
    public function getAuthPassword()
    {
        return $this->contrasena;
    }

    // Inversa: eventos donde soy voluntario (opcional)
    public function voluntariados()
    {
        return $this->belongsToMany(
            Evento::class,
            'evento_voluntarios',
            'usuario_id', // mi columna en pivote
            'evento_id'   // columna del evento
        )->withTimestamps();
    }

    // (Opcional) eventos creados por la ONG
    public function eventosCreados()
    {
        return $this->hasMany(Evento::class, 'ong_id', 'id_usuario');
    }
}
