<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\MegaEvento;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MegaEventController extends Controller
{
    // Lista propia (para home-ong)
    public function myMegaEvents(Request $request)
    {
        try {
            $user = $request->user();

            $mega = MegaEvento::where('ong_id', $user->id_usuario)
                ->orderBy('fecha_inicio', 'desc')
                ->get();

            $mega->transform(function($m){
                if ($m->imagenes && is_array($m->imagenes)) {
                    $m->imagenes = array_map(fn($p)=>Storage::url($p), $m->imagenes);
                }
                $m->_id             = $m->id;
                $m->fechaInicio     = optional($m->fecha_inicio)->toIso8601String();
                $m->imagenPrincipal = ['url' => $m->imagenes[0] ?? null];
                $m->type            = 'mega';
                return $m;
            });

            return response()->json(['success'=>true,'megaEventos'=>$mega]);
        } catch (\Exception $e) {
            return response()->json(['success'=>false,'error'=>'Error al listar mega-eventos: '.$e->getMessage()], 500);
        }
    }

    // (compatibilidad)
    public function byOng(Request $request, $ongId)
    {
        $user = $request->user();
        if (!$user || (string)$user->id_usuario !== (string)$ongId) {
            return response()->json(['success'=>false,'error'=>'No autorizado'], 403);
        }
        return $this->myMegaEvents($request);
    }
}
