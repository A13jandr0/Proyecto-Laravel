<?php
namespace App\Http\Controllers;

use App\Models\MegaEvento;
use App\Models\Evento;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MegaEventoController extends Controller
{
    public function create(Request $r)
    {
        $r->validate([
            'titulo'=>'required','fecha_inicio'=>'required|date','fecha_fin'=>'required|date',
            'ubicacion'=>'required','estado'=>'required|in:planificacion,convocatoria,organizacion,en_curso,finalizado,cancelado',
            'ong_organizadora_principal'=>'required|integer'
        ]);

        $fi=new \DateTime($r->fecha_inicio); $ff=new \DateTime($r->fecha_fin);
        if ($ff <= $fi) return response()->json(['success'=>false,'error'=>'La fecha de fin debe ser posterior a la fecha de inicio'],400);
        $lim = $r->filled('fecha_limite_inscripcion') ? new \DateTime($r->fecha_limite_inscripcion) : null;
        if ($lim && $lim >= $fi) return response()->json(['success'=>false,'error'=>'La fecha límite debe ser anterior a la fecha de inicio'],400);

        $esOng = DB::table('usuarios')->where('id_usuario',$r->ong_organizadora_principal)->where('tipo_usuario','ONG')->where('activo',true)->exists();
        if (!$esOng) return response()->json(['success'=>false,'error'=>'Solo ONGs activas pueden crear mega eventos'],403);

        $patro = is_array($r->patrocinadores)?$r->patrocinadores:(json_decode($r->patrocinadores ?? '[]',true) ?: []);
        $auspi = is_array($r->auspiciadores)?$r->auspiciadores:(json_decode($r->auspiciadores ?? '[]',true) ?: []);

        $doc = MegaEvento::create([
            'ong_organizadora_principal'=>$r->ong_organizadora_principal,
            'titulo'=>$r->titulo,'descripcion'=>$r->descripcion,
            'fecha_inicio'=>$fi,'fecha_fin'=>$ff,'fecha_limite_inscripcion'=>$lim,
            'ubicacion'=> is_string($r->ubicacion) ? ['direccion'=>$r->ubicacion,'ciudad'=>'','tipoLocacion'=>'presencial'] : $r->ubicacion,
            'categoria'=>$r->categoria ?? 'social',
            'tags'=> is_array($r->tags)?$r->tags:(json_decode($r->tags ?? '[]',true) ?: []),
            'objetivos'=> is_array($r->objetivos)?$r->objetivos:(json_decode($r->objetivos ?? '[]',true) ?: []),
            'resultados_esperados'=> is_array($r->resultados_esperados)?$r->resultados_esperados:(json_decode($r->resultados_esperados ?? '[]',true) ?: []),
            'capacidad_maxima'=>$r->capacidad_maxima ? (int)$r->capacidad_maxima : null,
            'requiere_aprobacion'=> (bool)$r->requiere_aprobacion,
            'certificacion_disponible'=> (bool)$r->certificacion_disponible,
            'contacto_info'=> $r->contacto_info ?? [],
            'imagenes_promocionales'=> [],
            'estado'=>$r->estado,'es_publico'=> (bool)$r->es_publico,'activo'=>true,
            'eventos_absorbidos'=>[],
            'empresas_patrocinadoras'=> array_map('intval',$patro),
            'empresas_auspiciadoras'=> array_map('intval',$auspi),
            'metricas'=>['totalEventosAbsorbidos'=>0,'totalInscritos'=>0,'totalAsistentes'=>0,'totalPatrocinadores'=>count($patro)+count($auspi),'porcentajeAsistencia'=>0]
        ]);

        foreach ($patro as $empresaId){
            DB::table('mega_evento_patrocinadores')->updateOrInsert([
                'mega_evento_id'=>$doc->id,'empresa_id'=>(int)$empresaId,'tipo_patrocinio'=>'patrocinador'
            ], ['activo'=>true]);
        }
        foreach ($auspi as $empresaId){
            DB::table('mega_evento_patrocinadores')->updateOrInsert([
                'mega_evento_id'=>$doc->id,'empresa_id'=>(int)$empresaId,'tipo_patrocinio'=>'auspiciador'
            ], ['activo'=>true]);
        }

        return response()->json([
            'success'=>true,'message'=>'Mega evento creado exitosamente',
            'megaEvento'=>[
                'id'=>$doc->id,'titulo'=>$doc->titulo,'estado'=>$doc->estado,
                'fechaLimiteInscripcion'=>$doc->fecha_limite_inscripcion,
                'esPublico'=>$doc->es_publico,
                'totalPatrocinadores'=>count($patro),'totalAuspiciadores'=>count($auspi)
            ]
        ],201);
    }

    // Listado público
    public function getAll(Request $r)
    {
      $categoria=$r->query('categoria'); $ciudad=$r->query('ciudad'); $estado=$r->query('estado','convocatoria');
      $pagina=(int)$r->query('pagina',1); $lim=(int)$r->query('limite',10); $skip=($pagina-1)*$lim;
      $f = [
        ['es_publico','=',true], ['activo','=',true],
      ];
      if ($estado!=='todos') $f[]=['estado','=',$estado];
      $q = MegaEvento::where($f)->where('fecha_inicio','>=',now())->orderBy('fecha_inicio');
      if ($categoria) $q->where('categoria',$categoria);
      if ($ciudad) $q->where('ubicacion->ciudad',$ciudad);
      $total=$q->count();
      $rows=$q->skip($skip)->take($lim)->get();
      // construir imagen principal dataUrl si existiera (opcional: si guardas binarios luego)
      return response()->json([
        'success'=>true,
        'megaEventos'=>$rows,
        'paginacion'=>['pagina'=>$pagina,'limite'=>$lim,'total'=>$total,'totalPaginas'=>(int)ceil($total/$lim)]
      ]);
    }

    // Buscar
    public function search(Request $r, string $termino)
    {
      $lim=(int)$r->query('limite',20);
      $q = MegaEvento::where('activo',true)->where('es_publico',true)
        ->whereIn('estado',['convocatoria','organizacion'])
        ->where(function($w) use($termino){
          $w->where('titulo','ilike',"%$termino%")
            ->orWhere('descripcion','ilike',"%$termino%")
            ->orWhereJsonContains('tags',$termino);
        })
        ->orderBy('fecha_inicio')->limit($lim)->get();
      return response()->json(['success'=>true,'termino'=>$termino,'megaEventos'=>$q,'total'=>$q->count()]);
    }

    // Cambiar estado (ONG dueña)
    public function changeStatus(Request $r, int $megaEventoId)
    {
      $r->validate(['nuevoEstado'=>'required|in:planificacion,convocatoria,organizacion,en_curso,finalizado,cancelado','ongId'=>'required|integer']);
      $m = MegaEvento::find($megaEventoId);
      if (!$m || !$m->activo) return response()->json(['success'=>false,'error'=>'Mega evento no encontrado'],404);
      if ($m->ong_organizadora_principal !== (int)$r->ongId) return response()->json(['success'=>false,'error'=>'No autorizado'],403);
      if ($r->nuevoEstado==='convocatoria' && count($m->eventos_absorbidos)===0) return response()->json(['success'=>false,'error'=>'Debe absorber al menos un evento'],400);

      $m->estado = $r->nuevoEstado;
      if ($r->nuevoEstado==='convocatoria') $m->es_publico = true;
      $m->save();

      DB::table('mega_eventos')->where('id',$m->id)->update(['estado'=>$m->estado,'es_publico'=>$m->es_publico]);

      return response()->json([
        'success'=>true,'message'=>"Estado cambiado a \"{$r->nuevoEstado}\"",
        'megaEvento'=>['id'=>$m->id,'titulo'=>$m->titulo,'estadoActual'=>$m->estado,'esPublico'=>$m->es_publico,'totalEventosAbsorbidos'=>count($m->eventos_absorbidos)]
      ]);
    }
}
