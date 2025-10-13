<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Evento;
use App\Models\Participacion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EventVolunteerController extends Controller
{
    // POST /api/eventos/{id}/participar  (Integrante externo)
    public function participar($id, Request $req)
    {
        $user = Auth::user();
        if (!$user) return response()->json(['success'=>false,'error'=>'No autenticado'], 401);

        // Si manejas roles: ejemplo 'Integrante externo'
        if (strcasecmp($user->tipo_usuario ?? '', 'Integrante externo') !== 0) {
            return response()->json(['success'=>false,'error'=>'Sólo Integrantes externos pueden participar'], 403);
        }

        $evento = Evento::find($id);
        if (!$evento) return response()->json(['success'=>false,'error'=>'Evento no encontrado'], 404);

        // Reglas simples de inscripción
        if (!$evento->inscripcionesAbiertas()) {
            return response()->json(['success'=>false,'error'=>'Inscripciones cerradas'], 403);
        }

        $created = Participacion::firstOrCreate([
            'evento_id'  => $evento->id,
            'usuario_id' => $user->id_usuario,
        ]);

        $total = Participacion::where('evento_id', $evento->id)->count();

        return response()->json([
            'success' => true,
            'mensaje' => 'Participación registrada',
            'totalVoluntarios' => $total,
            'yaParticipaba' => !$created->wasRecentlyCreated,
        ]);
    }

    // GET /api/eventos/{id}/voluntarios   (ONG dueña del evento)
    public function listarVoluntarios($id)
    {
        $user = Auth::user();
        if (!$user) return response()->json(['success'=>false,'error'=>'No autenticado'], 401);

        // El evento debe ser de esta ONG
        $evento = Evento::with(['voluntarios'])->find($id);
        if (!$evento) return response()->json(['success'=>false,'error'=>'Evento no encontrado'], 404);

        // Verifica que el usuario actual sea la ONG dueña (ajusta campo a tu esquema)
        if ((int)($evento->ong_id) !== (int)($user->id_usuario)) {
            return response()->json(['success'=>false,'error'=>'No autorizado'], 403);
        }

        return response()->json([
            'success'=>true,
            'total'  => $evento->voluntarios->count(),
            'voluntarios' => $evento->voluntarios->map(fn($u)=>[
                'id' => $u->id_usuario,
                'nombre' => $u->nombre,
            ]),
        ]);
    }
}
