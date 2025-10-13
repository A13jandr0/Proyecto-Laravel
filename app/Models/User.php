<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'tipo_usuario',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    // Si necesitas acceder a los eventos donde participa este usuario:
    public function eventosParticipa()
    {
        return $this->belongsToMany(Evento::class, 'evento_voluntarios', 'usuario_id', 'evento_id')->withTimestamps();
    }
}
