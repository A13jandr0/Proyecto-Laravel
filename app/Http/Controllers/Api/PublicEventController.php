<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Evento;
use Illuminate\Http\Request;

class PublicEventController extends Controller
{
    // GET /api/events
    public function index(Request $request)
    {
        $q      = $request->string('q')->toString();
        $tipo   = $request->string('tipo')->toString();
        $ciudad = $request->string('ciudad')->toString();

        $query = Evento::query()
            ->publicados()
            ->orderByDesc('fecha_inicio');

        if ($q)      $query->where('titulo', 'ilike', "%{$q}%");
        if ($tipo)   $query->where('tipo_evento', $tipo);
        if ($ciudad) $query->where('locacion', 'ilike', "%{$ciudad}%");

        $eventos = $query->get()->map(fn ($e) => $this->mapEvento($e));

        return response()->json([
            'success'  => true,
            'total'    => $eventos->count(),
            'eventos'  => $eventos,
            'paginacion' => [ 'total' => $eventos->count() ],
        ]);
    }

    // GET /api/events/buscar/{q}
    public function search(Request $request, $q)
    {
        $tipo   = $request->string('tipo')->toString();
        $ciudad = $request->string('ciudad')->toString();

        $query = Evento::query()
            ->publicados()
            ->where('titulo', 'ilike', "%{$q}%")
            ->orderByDesc('fecha_inicio');

        if ($tipo)   $query->where('tipo_evento', $tipo);
        if ($ciudad) $query->where('locacion', 'ilike', "%{$ciudad}%");

        $eventos = $query->get()->map(fn ($e) => $this->mapEvento($e));

        return response()->json([
            'success'  => true,
            'q'        => $q,
            'total'    => $eventos->count(),
            'eventos'  => $eventos,
        ]);
    }

    // GET /api/events/{id} (si quieres exponer detalle público)
    public function show($id)
    {
        $e = Evento::publicados()->find($id);
        if (!$e) return response()->json(['success' => false, 'error' => 'Evento no encontrado'], 404);

        return response()->json(['success' => true, 'evento' => $this->mapEvento($e)]);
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
        ];
    }
}
