<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class Usuario extends Authenticatable
{
    use HasApiTokens, Notifiable;

    protected $table = 'usuarios';

    // Clave primaria REAL
    protected $primaryKey = 'id_usuario';
    public $incrementing  = true;
    protected $keyType    = 'int';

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

    // Laravel usa 'password'; mapeamos a tu columna 'contrasena'
    public function getAuthPassword()
    {
        return $this->contrasena;
    }
}
