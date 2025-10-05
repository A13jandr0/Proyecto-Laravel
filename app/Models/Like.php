<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Like extends Model {
  protected $table='likes';
  public $timestamps=false;
  protected $fillable=['tipo_entidad','entidad_id','usuario_id','tipo_usuario','info_usuario','metadata','fecha_like','activo'];
  protected $casts=['info_usuario'=>'array','metadata'=>'array','activo'=>'boolean','fecha_like'=>'datetime'];
}
