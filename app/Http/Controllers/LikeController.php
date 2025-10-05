<?php
namespace App\Http\Controllers;

use App\Models\Like;
use App\Models\Evento;
use App\Models\MegaEvento;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LikeController extends Controller
{
    public function toggle(Request $r, string $tipoEntidad, int $entidadId)
    {
        if (!in_array($tipoEntidad,['evento','mega_evento'])) {
            return response()->json(['success'=>false,'error'=>'Tipo de entidad no válido'],400);
        }
        if ($tipoEntidad==='evento' && !Evento::where('id',$entidadId)->where('activo',true)->exists())
            return response()->json(['success'=>false,'error'=>'Evento no encontrado'],404);
        if ($tipoEntidad==='mega_evento' && !MegaEvento::where('id',$entidadId)->where('activo',true)->exists())
            return response()->json(['success'=>false,'error'=>'Mega evento no encontrado'],404);

        $u = $r->user();

        $nombre = $u->nombre_usuario;
        if ($u->tipo_usuario==='Empresa'){
            $n = DB::table('empresas')->where('id_usuario',$u->id_usuario)->value('nombre_empresa'); if($n) $nombre=$n;
        } elseif ($u->tipo_usuario==='ONG'){
            $n = DB::table('ongs')->where('id_usuario',$u->id_usuario)->value('nombre_ong'); if($n) $nombre=$n;
        } elseif ($u->tipo_usuario==='Integrante externo'){
            $n = DB::table('integrantes_externos')
                 ->selectRaw("COALESCE(nombres,'') || ' ' || COALESCE(apellidos,'') as nombre")
                 ->where('id_usuario',$u->id_usuario)->value('nombre'); if($n) $nombre=trim($n);
        }

        $infoUsuario = ['nombre'=>$nombre,'email'=>$u->correo_electronico];
        if ($u->avatar) $infoUsuario['avatar'] = 'data:image/jpeg;base64,'.base64_encode($u->avatar);

        $existing = Like::where([
            'tipo_entidad'=>$tipoEntidad,
            'entidad_id'=>$entidadId,
            'usuario_id'=>$u->id_usuario
        ])->first();

        $accion = null;
        if ($existing){
            $existing->delete();
            $accion='like_removido';
        } else {
            Like::create([
                'tipo_entidad'=>$tipoEntidad,
                'entidad_id'=>$entidadId,
                'usuario_id'=>$u->id_usuario,
                'tipo_usuario'=>$u->tipo_usuario,
                'info_usuario'=>$infoUsuario,
                'metadata'=>['ip'=>$r->ip(),'userAgent'=>$r->userAgent()],
                'activo'=>true
            ]);
            $accion='like_agregado';
        }

        $total = Like::where(['tipo_entidad'=>$tipoEntidad,'entidad_id'=>$entidadId])->count();

        return response()->json([
            'success'=>true,
            'accion'=>$accion,
            'totalLikes'=>$total,
            'usuario'=>['id'=>$u->id_usuario,'tipo'=>$u->tipo_usuario,'nombre'=>$nombre]
        ]);
    }

    public function list(Request $r, string $tipoEntidad, int $entidadId)
    {
        $pagina = (int)$r->query('pagina',1);
        $limite = (int)$r->query('limite',20);
        $skip = ($pagina-1)*$limite;

        $q = Like::where(['tipo_entidad'=>$tipoEntidad,'entidad_id'=>$entidadId,'activo'=>true])
              ->orderBy('fecha_like','desc');
        $total = $q->count();
        $likes = $q->skip($skip)->take($limite)->get();

        return response()->json([
            'success'=>true,
            'likes'=>$likes->map(fn($l)=>[
                'id'=>$l->id,
                'usuario'=>[
                    'id'=>$l->usuario_id,
                    'tipo'=>$l->tipo_usuario,
                    'nombre'=>$l->info_usuario['nombre'] ?? null,
                    'avatar'=>$l->info_usuario['avatar'] ?? null
                ],
                'fecha'=>$l->fecha_like
            ]),
            'totalLikes'=>$total,
            'paginacion'=>[
                'pagina'=>$pagina,'limite'=>$limite,'total'=>$total,
                'totalPaginas'=> (int)ceil($total/$limite)
            ]
        ]);
    }

    public function check(Request $r, string $tipoEntidad, int $entidadId)
    {
        $u = $r->user();
        $like = Like::where([
            'tipo_entidad'=>$tipoEntidad,
            'entidad_id'=>$entidadId,
            'usuario_id'=>$u->id_usuario
        ])->first();

        return response()->json(['success'=>true,'hasLike'=>!!$like,'fechaLike'=>$like?->fecha_like]);
    }

    public function stats(string $tipoEntidad, int $entidadId)
    {
        $total = Like::where(['tipo_entidad'=>$tipoEntidad,'entidad_id'=>$entidadId,'activo'=>true])->count();

        $porTipo = Like::select('tipo_usuario', DB::raw('COUNT(*) as c'))
            ->where(['tipo_entidad'=>$tipoEntidad,'entidad_id'=>$entidadId,'activo'=>true])
            ->groupBy('tipo_usuario')->pluck('c','tipo_usuario');

        $desde = now()->subDays(7);
        $porDia = Like::select(DB::raw("TO_CHAR(fecha_like, 'YYYY-MM-DD') as dia"), DB::raw('COUNT(*) as c'))
            ->where(['tipo_entidad'=>$tipoEntidad,'entidad_id'=>$entidadId,'activo'=>true])
            ->where('fecha_like','>=',$desde)
            ->groupBy('dia')->orderBy('dia')->get();

        $promedio = $porDia->sum('c') / 7;

        return response()->json([
            'success'=>true,
            'estadisticas'=>[
                'totalLikes'=>$total,
                'likesPorTipoUsuario'=>$porTipo,
                'likesUltimos7Dias'=>$porDia,
                'promedioLikesPorDia'=>$promedio
            ]
        ]);
    }

    public function mostLiked(Request $r)
    {
        $tipo = $r->query('tipoEntidad'); $dias=(int)$r->query('dias',30); $lim=(int)$r->query('limite',10);
        $desde = now()->subDays($dias);

        $q = Like::select('tipo_entidad','entidad_id', DB::raw('COUNT(*) as total'))
            ->where('activo',true)->where('fecha_like','>=',$desde);
        if ($tipo) $q->where('tipo_entidad',$tipo);
        $rows = $q->groupBy('tipo_entidad','entidad_id')->orderByDesc('total')->limit($lim)->get();

        $resp=[];
        foreach($rows as $row){
            if ($row->tipo_entidad==='evento'){
                $ent = Evento::select('id','titulo','fecha_inicio','estado','ong_id')->find($row->entidad_id);
            } else {
                $ent = MegaEvento::select('id','titulo','fecha_inicio','estado','ong_organizadora_principal')->find($row->entidad_id);
            }
            $resp[]=['_id'=>['tipoEntidad'=>$row->tipo_entidad,'entidadId'=>$row->entidad_id],'totalLikes'=>$row->total,'entidad'=>$ent];
        }

        return response()->json([
            'success'=>true,
            'entidadesMasPopulares'=>$resp,
            'filtros'=>['tipoEntidad'=>$tipo ?? 'todos','dias'=>$dias,'fechaDesde'=>$desde]
        ]);
    }

    public function mine(Request $r)
    {
        $u=$r->user();
        $tipo=$r->query('tipoEntidad');
        $pagina=(int)$r->query('pagina',1); $lim=(int)$r->query('limite',20); $skip=($pagina-1)*$lim;

        $q=Like::where(['usuario_id'=>$u->id_usuario,'activo'=>true]);
        if ($tipo) $q->where('tipo_entidad',$tipo);
        $total=$q->count();
        $likes=$q->orderBy('fecha_like','desc')->skip($skip)->take($lim)->get();

        $resp=[];
        foreach($likes as $l){
            $ent = $l->tipo_entidad==='evento'
                ? Evento::select('id','titulo','fecha_inicio','estado')->find($l->entidad_id)
                : MegaEvento::select('id','titulo','fecha_inicio','estado')->find($l->entidad_id);
            $resp[]=['id'=>$l->id,'tipoEntidad'=>$l->tipo_entidad,'entidad'=>$ent,'fecha'=>$l->fecha_like];
        }

        return response()->json([
            'success'=>true,'likes'=>$resp,
            'paginacion'=>['pagina'=>$pagina,'limite'=>$lim,'total'=>$total,'totalPaginas'=>(int)ceil($total/$lim)]
        ]);
    }
}
