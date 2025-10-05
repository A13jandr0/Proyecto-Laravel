<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class MegaEvento extends Model {
  protected $table='mega_eventos';
  protected $fillable = [ 'ong_organizadora_principal','titulo','descripcion','fecha_inicio','fecha_fin','fecha_limite_inscripcion','ubicacion','categoria','tags','objetivos','resultados_esperados','capacidad_maxima','requiere_aprobacion','certificacion_disponible','contacto_info','imagenes_promocionales','estado','es_publico','activo','eventos_absorbidos','empresas_patrocinadoras','empresas_auspiciadoras','metricas' ];
  protected $casts=['fecha_inicio'=>'datetime','fecha_fin'=>'datetime','fecha_limite_inscripcion'=>'datetime','ubicacion'=>'array','tags'=>'array','objetivos'=>'array','resultados_esperados'=>'array','contacto_info'=>'array','imagenes_promocionales'=>'array','es_publico'=>'boolean','activo'=>'boolean','eventos_absorbidos'=>'array','empresas_patrocinadoras'=>'array','empresas_auspiciadoras'=>'array','metricas'=>'array'];
  public function ong(){ return $this->belongsTo(Usuario::class,'ong_organizadora_principal'); }
}
