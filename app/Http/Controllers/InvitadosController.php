<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Evento;

class InvitadosController extends Controller
{
    public function crear(Request $r)
    {
        $r->validate([
            'nombres'=>'required','apellidos'=>'required',
            'cedula_identidad'=>'required','tipo_invitado'=>'required'
        ]);

        $existe = DB::table('invitados_especiales')->where('cedula_identidad',$r->cedula_identidad)->exists();
        if ($existe) return response()->json(['success'=>false,'error'=>'Ya existe un invitado con esta cédula'],409);

        $id = DB::table('invitados_especiales')->insertGetId([
            'nombres'=>trim($r->nombres),'apellidos'=>trim($r->apellidos),
            'cedula_identidad'=>trim($r->cedula_identidad),
            'email'=>$r->email?trim($r->email):null,
            'telefono'=>$r->telefono?trim($r->telefono):null,
            'tipo_invitado'=>$r->tipo_invitado,
            'fecha_registro'=>now(),'activo'=>true
        ], 'id_invitado');

        return response()->json(['success'=>true,'message'=>'Invitado creado','invitado'=>[
            'id'=>$id,'nombre'=>trim($r->nombres).' '.trim($r->apellidos),'cedula'=>$r->cedula_identidad
        ]],201);
    }

    public function listar(Request $r)
    {
        $tipo=$r->query('tipo_invitado'); $bus=$r->query('busqueda'); $lim=(int)$r->query('limite',50); $pag=(int)$r->query('pagina',1);
        $off = ($pag-1)*$lim;

        $q = DB::table('invitados_especiales as ie')->where('ie.activo',true)
            ->leftJoin('vw_estadisticas_invitados as stats','ie.id_invitado','=','stats.id_invitado')
            ->selectRaw("ie.id_invitado, ie.nombres || ' ' || ie.apellidos AS nombre_completo, ie.cedula_identidad, ie.email, ie.telefono, ie.tipo_invitado, ie.fecha_registro, COALESCE(stats.total_eventos,0) AS total_eventos, COALESCE(stats.total_mega_eventos,0) AS total_mega_eventos, COALESCE(stats.total_asistencias,0) AS total_asistencias");

        if ($tipo) $q->where('ie.tipo_invitado',$tipo);
        if ($bus) $q->where(function($w) use($bus){
            $w->where('ie.nombres','ilike',"%$bus%")
              ->orWhere('ie.apellidos','ilike',"%$bus%")
              ->orWhere('ie.cedula_identidad','ilike',"%$bus%");
        });

        $total = (clone $q)->count();
        $rows = $q->orderByDesc('ie.fecha_registro')->offset($off)->limit($lim)->get();

        return response()->json([
            'success'=>true,'invitados'=>$rows,
            'paginacion'=>['pagina'=>$pag,'limite'=>$lim,'total'=>$total,'totalPaginas'=>(int)ceil($total/$lim)]
        ]);
    }

    public function obtenerPorIdOCedula(string $identificador)
    {
        $q = DB::table('invitados_especiales as ie')
            ->leftJoin('vw_estadisticas_invitados as stats','ie.id_invitado','=','stats.id_invitado')
            ->selectRaw("ie.*, COALESCE(stats.total_eventos,0) AS total_eventos, COALESCE(stats.total_mega_eventos,0) AS total_mega_eventos, COALESCE(stats.total_asistencias,0) AS total_asistencias")
            ->where('ie.activo',true);

        if (is_numeric($identificador)) $q->where('ie.id_invitado',$identificador);
        else $q->where('ie.cedula_identidad',$identificador);

        $row = $q->first();
        if (!$row) return response()->json(['success'=>false,'error'=>'Invitado especial no encontrado'],404);

        return response()->json(['success'=>true,'invitado'=>$row]);
    }

    public function agregarAEvento(Request $r, int $eventoId)
    {
        $ev = Evento::find($eventoId,['id']); if(!$ev) return response()->json(['success'=>false,'error'=>'Evento no encontrado'],404);

        $invitados = $this->parseInvitados($r->input('invitados'));
        if (!$invitados) return response()->json(['success'=>false,'error'=>'Se debe proporcionar un array de invitados'],400);

        $foto = $r->file('foto') ? file_get_contents($r->file('foto')->getRealPath()) : null;

        return DB::transaction(function() use($invitados,$foto,$eventoId){
            $res=[];
            foreach($invitados as $inv){
                $ced = trim($inv['cedula_identidad'] ?? '');
                $rol = trim($inv['rol_evento'] ?? '');
                if (!$ced || !$rol) { $res[]=['cedula'=>$ced ?: '—','error'=>'Faltan datos esenciales (cédula y rol_evento)']; continue; }

                $row = DB::table('invitados_especiales')->where(['cedula_identidad'=>$ced,'activo'=>true])->first(['id_invitado','nombres','apellidos']);
                if ($row){
                    $invitadoId = $row->id_invitado;
                    if ($foto) DB::table('invitados_especiales')->where('id_invitado',$invitadoId)->update(['foto'=>$foto]);
                    $res[]=['cedula'=>$ced,'nombre'=>$row->nombres.' '.$row->apellidos,'accion'=>'Invitado existente reutilizado'];
                } else {
                    $must=['nombres','apellidos','tipo_invitado'];
                    foreach($must as $m) if (empty($inv[$m])) { $res[]=['cedula'=>$ced,'error'=>'Faltan datos para crear invitado']; continue 2; }
                    $invitadoId = DB::table('invitados_especiales')->insertGetId([
                        'nombres'=>trim($inv['nombres']),'apellidos'=>trim($inv['apellidos']),
                        'cedula_identidad'=>$ced,'email'=>$inv['email']??null,'telefono'=>$inv['telefono']??null,
                        'tipo_invitado'=>$inv['tipo_invitado'],'foto'=>$foto,'activo'=>true,'fecha_registro'=>now()
                    ], 'id_invitado');
                    $res[]=['cedula'=>$ced,'nombre'=>$inv['nombres'].' '.$inv['apellidos'],'accion'=>'Nuevo invitado creado'];
                }

                $exists = DB::table('evento_invitados_especiales')->where(['evento_id'=>$eventoId,'invitado_id'=>$invitadoId])->exists();
                if (!exists){
                    DB::table('evento_invitados_especiales')->insert([
                        'evento_id'=>$eventoId,'invitado_id'=>$invitadoId,
                        'rol_evento'=>$rol,'observaciones'=>$inv['observaciones'] ?? null,
                        'estado_invitacion'=>'enviada','fecha_invitacion'=>now()
                    ]);
                    $idx=array_key_last($res); $res[$idx]['rol']=$rol; $res[$idx]['agregado_evento']=true;
                } else {
                    $idx=array_key_last($res); $res[$idx]['nota']='Ya estaba invitado al evento';
                }
            }
            return response()->json([
                'success'=>true,
                'message'=>"Lista de invitados procesada para el evento {$eventoId}",
                'resultados'=>$res,
                'resumen'=>[
                    'total_procesados'=>count($invitados),
                    'exitosos'=>count(array_filter($res,fn($x)=>empty($x['error']))),
                    'errores'=>count(array_filter($res,fn($x)=>!empty($x['error'])))
                ]
            ]);
        });
    }

    public function obtenerDeEvento(int $eventoId)
    {
        $rows = DB::select("
            SELECT ie.id_invitado,
                   ie.nombres || ' ' || ie.apellidos AS nombre_completo,
                   ie.cedula_identidad, ie.email, ie.telefono, ie.tipo_invitado,
                   eie.rol_evento, eie.estado_invitacion, eie.asistencia, eie.fecha_invitacion, eie.observaciones,
                   ie.foto
            FROM evento_invitados_especiales eie
            JOIN invitados_especiales ie ON ie.id_invitado = eie.invitado_id
            WHERE eie.evento_id = ? AND ie.activo = true
            ORDER BY ie.nombres, ie.apellidos
        ", [$eventoId]);

        $map = array_map(function($r){
            $raw = $r->foto;
            $base64 = null;
            if (is_resource($raw)) { $base64 = base64_encode(stream_get_contents($raw)); }
            elseif (!is_null($raw)) { $base64 = base64_encode($raw); }
            return [
                'id_invitado'=>$r->id_invitado,
                'nombre_completo'=>$r->nombre_completo,
                'cedula_identidad'=>$r->cedula_identidad,
                'email'=>$r->email,'telefono'=>$r->telefono,
                'tipo_invitado'=>$r->tipo_invitado,'rol_evento'=>$r->rol_evento,
                'estado_invitacion'=>$r->estado_invitacion,'asistencia'=>$r->asistencia,
                'fecha_invitacion'=>$r->fecha_invitacion,'observaciones'=>$r->observaciones,
                'tiene_foto'=>!!$base64,'foto_url'=>$base64 ? ('data:image/jpeg;base64,'.$base64) : null
            ];
        }, $rows);

        return response()->json(['success'=>true,'invitados'=>$map]);
    }

    public function cambiarEstadoInvitacion(Request $r, int $eventoId, int $invitadoId)
    {
        $r->validate(['estado'=>'required|in:enviada,confirmada,cancelada,rechazada']);
        DB::table('evento_invitados_especiales')
            ->where(['evento_id'=>$eventoId,'invitado_id'=>$invitadoId])
            ->update(['estado_invitacion'=>$r->estado]);
        return response()->json(['success'=>true,'message'=>"Estado actualizado a \"{$r->estado}\""]);
    }

    public function eliminarDeEvento(int $eventoId, int $invitadoId)
    {
        $n = DB::table('evento_invitados_especiales')->where(['evento_id'=>$eventoId,'invitado_id'=>$invitadoId])->delete();
        if (!$n) return response()->json(['success'=>false,'error'=>'Relación invitado-evento no encontrada'],404);
        return response()->json(['success'=>true,'message'=>'Invitado eliminado del evento']);
    }

    private function parseInvitados($raw)
    {
        if (is_array($raw)) return $raw;
        if (is_string($raw)) { $arr=json_decode($raw,true); return is_array($arr)?$arr:null; }
        return null;
    }
}
