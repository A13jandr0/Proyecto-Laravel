<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class IntegranteExterno extends Model {
  protected $table='integrantes_externos';
  protected $primaryKey='id_usuario';
  public $timestamps=false;
  protected $fillable=['nombres','apellidos','fecha_nacimiento','Email','PhoneNumber','descripcion'];
}
