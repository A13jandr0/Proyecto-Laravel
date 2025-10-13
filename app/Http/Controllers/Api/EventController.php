<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Evento;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class EventController extends Controller
{
    private function currentUserKey(Request $request)
    {
        $u = $request->user();
        if (!$u) return null;
        return method_exists($u, 'getKey') ? $u->getKey() : ($u->id_usuario ?? $u->id ?? null);
    }

    private function getCurrentUserId(Request $request): ?int
    {
        $u = $request->user();
        if (!$u) return null;
        return (int) ($u->id_usuario ?? $u->id ?? null);
    }

    private function getCurrentUserTipo(Request $request): string
    {
        $u = $request->user();
        $tipo = $u->tipo_usuario ?? $u->tipo ?? '';
        return strtolower((string)$tipo);
    }

    // ===== LISTADOS =====
    public function indexAll(Request $request)
    {
        $q      = $request->string('q')->toString();
        $estado = $request->string('estado')->toString();
        $tipo   = $request->string('tipo')->toString();
        $ciudad = $request->string('ciudad')->toString();

        $query = Evento::query()->withCount('voluntarios');

        if ($q)      $query->where('titulo', 'ilike', "%{$q}%");
        if ($estado && in_array($estado, ['borrador','publicado','cancelado'])) $query->where('estado', $estado);
        if ($tipo)   $query->where('tipo_evento', $tipo);
        if ($ciudad) $query->where('locacion', 'ilike', "%{$ciudad}%");

        $eventos = $query->orderByDesc('fecha_inicio')->get()
            ->map(fn($e) => $this->mapEvento($e));

        return response()->json([
            'success' => true,
            'total'   => $eventos->count(),
            'eventos' => $eventos,
        ]);
    }

    public function misEventos(Request $request)
    {
        $ongId = $this->currentUserKey($request);
        if (!$ongId) return response()->json(['success' => false, 'error' => 'Usuario no autenticado'], 401);

        $eventos = Evento::ownedBy($ongId)
            ->withCount('voluntarios')
            ->orderByDesc('fecha_inicio')
            ->get()
            ->map(fn($e) => $this->mapEvento($e));

        return response()->json([
            'success' => true,
            'total'   => $eventos->count(),
            'eventos' => $eventos,
            'ong_id'  => $ongId,
        ]);
    }

    // ===== DETALLE =====
    public function show(Request $request, $id)
    {
        $ongId  = $this->currentUserKey($request);
        $evento = Evento::withCount('voluntarios')->find($id);

        if (!$evento) return response()->json(['success' => false, 'error' => 'Evento no encontrado'], 404);
        if ((int)$evento->ong_id !== (int)$ongId) return response()->json(['success' => false, 'error' => 'No autorizado para ver este evento'], 403);

        return response()->json(['success' => true, 'evento' => $this->mapEvento($evento)]);
    }

    // ===== ESTADÍSTICAS =====
    public function estadisticas(Request $request, $id)
    {
        $ongId = $this->currentUserKey($request);
        if (!$ongId) return response()->json(['success' => false, 'error' => 'No autenticado'], 401);

        $evento = Evento::query()
            ->withCount([
                'voluntarios as total_inscritos',
                'voluntarios as total_asistentes' => function ($q) { try { $q->wherePivot('asistio', true); } catch (\Throwable $e) {} },
            ])
            ->find($id);

        if (!$evento) return response()->json(['success' => false, 'error' => 'Evento no encontrado'], 404);
        if ((int)$evento->ong_id !== (int)$ongId) return response()->json(['success' => false, 'error' => 'No autorizado'], 403);

        $participantesPorTipo = [];
        try {
            $rows = DB::table('evento_voluntarios')
                ->select(DB::raw("COALESCE(tipo,'Sin tipo') AS tipo"), DB::raw('count(*) as cnt'))
                ->where('evento_id', $evento->id)
                ->groupBy('tipo')
                ->get();
            foreach ($rows as $r) $participantesPorTipo[$r->tipo] = (int)$r->cnt;
        } catch (\Throwable $e) {}

        $imagenes = is_array($evento->imagenes) ? $evento->imagenes : [];
        $tiposImagenes = [];
        foreach ($imagenes as $img) {
            $ext = strtolower(pathinfo(parse_url($img, PHP_URL_PATH) ?? '', PATHINFO_EXTENSION));
            $key = $ext ?: 'sin_ext';
            $tiposImagenes[$key] = ($tiposImagenes[$key] ?? 0) + 1;
        }

        $totalInscritos  = (int) ($evento->total_inscritos ?? 0);
        $totalAsistentes = (int) ($evento->total_asistentes ?? 0);
        $capacidadMaxima = $evento->capacidad_max ?? null;

        $porcentajeAsistencia = $totalInscritos > 0
            ? round(($totalAsistentes / $totalInscritos) * 100, 1)
            : 0;

        $espaciosDisponibles = is_null($capacidadMaxima) ? null : max(0, (int)$capacidadMaxima - $totalInscritos);

        return response()->json([
            'success'      => true,
            'estadisticas' => [
                'evento' => [
                    'titulo'      => $evento->titulo,
                    'fechaInicio' => optional($evento->fecha_inicio)->toDateTimeString() ?? (string) $evento->fecha_inicio,
                    'estado'      => $evento->estado,
                ],
                'participacion' => [
                    'totalInscritos'        => $totalInscritos,
                    'totalAsistentes'       => $totalAsistentes,
                    'porcentajeAsistencia'  => $porcentajeAsistencia,
                    'capacidadMaxima'       => $capacidadMaxima,
                    'espaciosDisponibles'   => $espaciosDisponibles,
                    'participantesPorTipo'  => $participantesPorTipo,
                ],
                'contenido' => [
                    'totalImagenes' => count($imagenes),
                    'tiposImagenes' => $tiposImagenes,
                ],
            ],
        ]);
    }

    // ===== CREAR =====
    public function store(Request $request)
    {
        $ongId = $this->currentUserKey($request);
        if (!$ongId) return response()->json(['success' => false, 'error' => 'No autenticado'], 401);

        $data = $request->validate([
            'titulo'               => 'required|string|max:200',
            'descripcion'          => 'nullable|string',
            'fecha_inicio'         => 'required|date',
            'fecha_final'          => 'nullable|date|after_or_equal:fecha_inicio',
            'limite_inscripcion'   => 'nullable|date',
            'tipo_evento'          => 'required|string|max:50',
            'capacidad_max'        => 'nullable|integer|min:1',
            'inscripcion_abierta'  => 'boolean',
            'estado'               => 'required|string|in:borrador,publicado,cancelado',
            'lat'                  => 'nullable|numeric',
            'lng'                  => 'nullable|numeric',
            'locacion'             => 'nullable|string',
        ]);

        $data['ong_id'] = $ongId;

        $imagenes = [];
        if ($request->hasFile('imagenesPromocionales')) {
            foreach ($request->file('imagenesPromocionales') as $file) {
                if ($file->isValid()) {
                    $path = $file->store('eventos', 'public');
                    $imagenes[] = Storage::url($path);
                }
            }
        }
        if (!empty($imagenes)) $data['imagenes'] = $imagenes;

        $evento = Evento::create($data);

        return response()->json([
            'success' => true,
            'evento'  => $this->mapEvento($evento),
            'message' => 'Evento creado exitosamente'
        ], 201);
    }

    // ===== ACTUALIZAR =====
    public function update(Request $request, $id)
    {
        $ongId  = $this->currentUserKey($request);
        $evento = Evento::find($id);

        if (!$evento) return response()->json(['success' => false, 'error' => 'Evento no encontrado'], 404);
        if ((int)$evento->ong_id !== (int)$ongId) return response()->json(['success' => false, 'error' => 'No autorizado para editar este evento'], 403);

        $data = $request->validate([
            'titulo'               => 'sometimes|required|string|max:200',
            'descripcion'          => 'nullable|string',
            'fecha_inicio'         => 'sometimes|required|date',
            'fecha_final'          => 'nullable|date|after_or_equal:fecha_inicio',
            'limite_inscripcion'   => 'nullable|date',
            'tipo_evento'          => 'sometimes|required|string|max:50',
            'capacidad_max'        => 'nullable|integer|min:1',
            'inscripcion_abierta'  => 'boolean',
            'estado'               => 'sometimes|required|string|in:borrador,publicado,cancelado',
            'lat'                  => 'nullable|numeric',
            'lng'                  => 'nullable|numeric',
            'locacion'             => 'nullable|string',
            'eliminar_imagenes'    => 'nullable|in:0,1',
        ]);

        if (!array_key_exists('lat', $data)) $data['lat'] = $evento->lat;
        if (!array_key_exists('lng', $data)) $data['lng'] = $evento->lng;

        if (($data['eliminar_imagenes'] ?? '0') === '1') {
            $data['imagenes'] = [];
        } else {
            if ($request->hasFile('imagenesPromocionales')) {
                $nuevas = [];
                foreach ($request->file('imagenesPromocionales') as $file) {
                    if ($file->isValid()) {
                        $path = $file->store('eventos', 'public');
                        $nuevas[] = Storage::url($path);
                    }
                }
                if (!empty($nuevas)) $data['imagenes'] = $nuevas;
            }
        }

        unset($data['eliminar_imagenes']);

        $evento->update($data);

        return response()->json([
            'success' => true,
            'evento'  => $this->mapEvento($evento),
            'message' => 'Evento actualizado exitosamente'
        ]);
    }

    // ===== ELIMINAR =====
    public function destroy(Request $request, $id)
    {
        $ongId  = $this->currentUserKey($request);
        $evento = Evento::find($id);

        if (!$evento) return response()->json(['success' => false, 'error' => 'Evento no encontrado'], 404);
        if ((int)$evento->ong_id !== (int)$ongId) return response()->json(['success' => false, 'error' => 'No autorizado para eliminar este evento'], 403);

        $evento->delete();

        return response()->json(['success' => true, 'message' => 'Evento eliminado exitosamente']);
    }

    // ===== VOLUNTARIOS (ONG dueña) =====
    public function voluntarios(Request $request, $id)
    {
        $ongId  = $this->currentUserKey($request);
        $evento = Evento::with('voluntarios:id_usuario,nombre_usuario')->find($id);

        if (!$evento) return response()->json(['success' => false, 'error' => 'Evento no encontrado'], 404);
        if ((int)$evento->ong_id !== (int)$ongId) return response()->json(['success' => false, 'error' => 'No autorizado'], 403);

        $vols = $evento->voluntarios->map(fn($u) => [
            'id'     => $u->id_usuario,
            'nombre' => $u->nombre_usuario,
        ]);

        return response()->json([
            'success'       => true,
            'evento_id'     => $evento->id,
            'evento_titulo' => $evento->titulo,
            'total'         => $vols->count(),
            'voluntarios'   => $vols,
        ]);
    }

    // ===== PARTICIPAR / CANCELAR =====
    public function participar(Request $request, $id)
    {
        $userId = $this->getCurrentUserId($request);
        if (!$userId) return response()->json(['success' => false, 'error' => 'No autenticado'], 401);

        $tipo = $this->getCurrentUserTipo($request);
        if (!in_array($tipo, ['integrante', 'integrante externo', 'usuario', 'user'])) {
            return response()->json(['success' => false, 'error' => 'No tienes permisos para participar'], 403);
        }

        $evento = Evento::find($id);
        if (!$evento) return response()->json(['success' => false, 'error' => 'Evento no encontrado'], 404);
        if ($evento->estado !== 'publicado') return response()->json(['success' => false, 'error' => 'Este evento no está publicado'], 422);
        if (!$evento->inscripcionesAbiertas()) return response()->json(['success' => false, 'error' => 'Inscripciones cerradas'], 422);

        if (!is_null($evento->capacidad_max)) {
            $inscritos = DB::table('evento_voluntarios')->where('evento_id', $evento->id)->count();
            if ($inscritos >= (int)$evento->capacidad_max) {
                return response()->json(['success' => false, 'error' => 'Cupo lleno'], 409);
            }
        }

        $ya = DB::table('evento_voluntarios')
            ->where('evento_id', $evento->id)
            ->where('usuario_id', $userId)
            ->exists();
        if ($ya) {
            return response()->json([
                'success' => true,
                'message' => 'Ya estabas participando',
                'evento'  => ['id' => $evento->id, 'titulo' => $evento->titulo],
                'ya_participaba' => true,
            ], 200);
        }

        DB::table('evento_voluntarios')->insert([
            'evento_id'  => $evento->id,
            'usuario_id' => $userId,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Inscripción registrada',
            'evento'  => ['id' => $evento->id, 'titulo' => $evento->titulo],
        ], 201);
    }

    public function cancelarParticipacion(Request $request, $id)
    {
        $userId = $this->getCurrentUserId($request);
        if (!$userId) return response()->json(['success' => false, 'error' => 'No autenticado'], 401);

        $evento = Evento::find($id);
        if (!$evento) return response()->json(['success' => false, 'error' => 'Evento no encontrado'], 404);

        DB::table('evento_voluntarios')
            ->where('evento_id', $evento->id)
            ->where('usuario_id', $userId)
            ->delete();

        return response()->json([
            'success' => true,
            'message' => 'Participación cancelada',
            'evento'  => ['id' => $evento->id, 'titulo' => $evento->titulo],
        ]);
    }

    // ===== DEBUG =====
    public function whoAmI(Request $request)
    {
        $u = $request->user();
        return response()->json([
            'success' => true,
            'key'     => $u ? ($u->id_usuario ?? $u->id) : null,
            'attrs'   => $u,
        ]);
    }

    private function mapEvento(Evento $e): array
    {
        return [
            'id'                  => $e->id,
            '_id'                 => $e->id,
            'titulo'              => $e->titulo,
            'descripcion'         => $e->descripcion,
            'fecha_inicio'        => $e->fecha_inicio,
            'fecha_final'         => $e->fecha_final,
            'limite_inscripcion'  => $e->limite_inscripcion,
            'tipo_evento'         => $e->tipo_evento,
            'capacidad_max'       => $e->capacidad_max,
            'inscripcion_abierta' => (bool) $e->inscripcion_abierta,
            'estado'              => $e->estado,
            'lat'                 => $e->lat,
            'lng'                 => $e->lng,
            'locacion'            => $e->locacion,
            'imagenes'            => $e->imagenes ?? [],
            'imagenPrincipal'     => $e->imagen_principal
                ? ['url' => $e->imagen_principal]
                : (count($e->imagenes ?? []) ? ['url' => $e->imagenes[0]] : null),
            'voluntarios_count'   => $e->voluntarios_count ?? 0,
            'ong_id'              => $e->ong_id,
        ];
    }
}
