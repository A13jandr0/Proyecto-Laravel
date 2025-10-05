<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Ong extends Model {
  protected $table='ongs';
  protected $primaryKey='id_usuario';
  public $timestamps=false;
  protected $fillable=['nombre_ong','NIT','direccion','telefono','sitio_web','descripcion'];
}
