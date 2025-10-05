<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Empresa extends Model {
  protected $table='empresas';
  protected $primaryKey='id_usuario';
  public $timestamps=false;
  protected $fillable=['nombre_empresa','NIT','direccion','telefono','sitio_web','descripcion'];
}
