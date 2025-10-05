<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class InvitadoEspecial extends Model {
  protected $table='invitados_especiales';
  protected $primaryKey='id_invitado';
  public $timestamps=false;
  protected $fillable=['nombres','apellidos','cedula_identidad','email','telefono','tipo_invitado','foto','activo'];
  protected $casts=['activo'=>'boolean'];
}
