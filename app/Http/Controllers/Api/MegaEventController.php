<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\MegaEvento;
use App\Models\MegaEventoObjetivo;
use App\Models\MegaEventoResultado;
use App\Models\MegaEventoTag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class MegaEventController extends Controller
{
    private function currentUserKey(Request $request)
    {
        $u = $request->user();
        if (!$u) return null;
        return method_exists($u, 'getKey') ? $u->getKey() : ($u->id_usuario ?? $u->id ?? null);
    }

    // POST /api/mega-eventos
    public function store(Request $request)
    {
        $ongId = $this->currentUserKey($request);
        if (!$ongId) return response()->json(['success' => false, 'error' => 'No autenticado'], 401);

        $data = $request->validate([
            'titulo'                   => 'required|string|max:200',
            'descripcion'              => 'nullable|string',
            'fechaInicio'              => 'nullable|date',
            'fechaFin'                 => 'nullable|date|after_or_equal:fechaInicio',
            'fechaLimiteInscripcion'   => 'nullable|date',
            'ubicacion'                => 'nullable|string|max:255',
            'categoria'                => 'required|string|max:50',
            'capacidadMaxima'          => 'nullable|integer|min:1',
            'estado'                   => 'required|string|in:borrador,publicado,cancelado',
            'requiereAprobacion'       => 'nullable|boolean',
            'certificacionDisponible'  => 'nullable|boolean',
            'esPublico'                => 'nullable|boolean',
            'tags'                     => 'required|array|min:1',
            'tags.*'                   => 'string|max:50',
            'objetivos'                => 'required|array|min:1',
            'objetivos.*'              => 'string|min:3',
            'resultadosEsperados'      => 'required|array|min:1',
            'resultadosEsperados.*'    => 'string|min:3',
            'patrocinadores'           => 'nullable|array',
            'patrocinadores.*'         => 'integer',
            'auspiciadores'            => 'nullable|array',
            'auspiciadores.*'          => 'integer',
            'imagenes'                 => 'nullable|array',
            'imagenes.*'               => 'image|max:5120',
            'contactoInfo'             => 'nullable|array',
        ]);

        return DB::transaction(function () use ($data, $ongId, $request) {

            // Imágenes
            $imagenesUrls = [];
            if ($request->hasFile('imagenes')) {
                foreach ($request->file('imagenes') as $imagen) {
                    $path = $imagen->store('mega-eventos', 'public');
                    $imagenesUrls[] = Storage::url($path);
                }
            }

            $mega = MegaEvento::create([
                'ong_id'                   => $ongId,
                'titulo'                   => $data['titulo'],
                'descripcion'              => $data['descripcion'] ?? null,
                'fecha_inicio'             => $data['fechaInicio'] ?? null,
                'fecha_fin'                => $data['fechaFin'] ?? null,
                'fecha_limite_inscripcion' => $data['fechaLimiteInscripcion'] ?? null,
                'ubicacion'                => $data['ubicacion'] ?? null,
                'categoria'                => $data['categoria'],
                'capacidad_maxima'         => $data['capacidadMaxima'] ?? null,
                'estado'                   => $data['estado'],
                'requiere_aprobacion'      => (bool)($data['requiereAprobacion'] ?? false),
                'certificacion_disponible' => (bool)($data['certificacionDisponible'] ?? false),
                'es_publico'               => (bool)($data['esPublico'] ?? true),
                'imagenes'                 => $imagenesUrls,
            ]);

            if (isset($data['contactoInfo'])) {
                $mega->contacto_info = $data['contactoInfo'];
                $mega->save();
            }

            // ONG organizadora principal
            DB::table('mega_evento_ongs_organizadoras')->insert([
                'mega_evento_id' => $mega->id,
                'ong_id'         => $ongId,
                'created_at'     => now(),
                'updated_at'     => now(),
            ]);

            foreach ($data['tags'] as $tag) {
                MegaEventoTag::create(['mega_evento_id' => $mega->id, 'tag' => $tag]);
            }
            foreach ($data['objetivos'] as $txt) {
                MegaEventoObjetivo::create(['mega_evento_id' => $mega->id, 'texto' => $txt]);
            }
            foreach ($data['resultadosEsperados'] as $txt) {
                MegaEventoResultado::create(['mega_evento_id' => $mega->id, 'texto' => $txt]);
            }

            foreach (($data['patrocinadores'] ?? []) as $empId) {
                DB::table('mega_evento_patrocinadores')->insert([
                    'mega_evento_id' => $mega->id,
                    'empresa_id'     => $empId,
                    'created_at'     => now(),
                    'updated_at'     => now(),
                ]);
            }
            foreach (($data['auspiciadores'] ?? []) as $empId) {
                DB::table('mega_evento_auspiciadores')->insert([
                    'mega_evento_id' => $mega->id,
                    'empresa_id'     => $empId,
                    'created_at'     => now(),
                    'updated_at'     => now(),
                ]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Mega evento creado exitosamente',
                'mega'    => [
                    'id'          => $mega->id,
                    'titulo'      => $mega->titulo,
                    'descripcion' => $mega->descripcion,
                    'estado'      => $mega->estado,
                    'ong_id'      => $mega->ong_id,
                    'fechaInicio' => $mega->fecha_inicio,
                    'imagenes'    => $mega->imagenes,
                ],
            ], 201);
        });
    }

    // GET /api/mega-eventos/mis
    public function mis(Request $request)
    {
        $ongId = $this->currentUserKey($request);
        if (!$ongId) return response()->json(['success' => false, 'error' => 'No autenticado'], 401);

        $items = MegaEvento::query()
            ->where('ong_id', $ongId)
            ->orderByDesc('fecha_inicio')
            ->get()
            ->map(fn($m) => [
                'id'                  => $m->id,
                '_id'                 => $m->id,
                'titulo'              => $m->titulo,
                'descripcion'         => $m->descripcion,
                'fecha_inicio'        => $m->fecha_inicio,
                'fecha_final'         => $m->fecha_fin,
                'limite_inscripcion'  => $m->fecha_limite_inscripcion,
                'tipo_evento'         => 'mega',
                'capacidad_max'       => $m->capacidad_maxima,
                'inscripcion_abierta' => $m->es_publico,
                'estado'              => $m->estado,
                'locacion'            => $m->ubicacion,
                'imagenes'            => $m->imagenes ?? [],
                'imagenPrincipal'     => $m->imagen_principal ? ['url' => $m->imagen_principal] : null,
                'voluntarios_count'   => 0,
                'ong_id'              => $m->ong_id,
            ]);

        return response()->json([
            'success' => true,
            'total'   => $items->count(),
            'eventos' => $items,
        ]);
    }

    public function show(Request $request, $id)
    {
        $ongId = $this->currentUserKey($request);
        if (!$ongId) return response()->json(['success' => false, 'error' => 'No autenticado'], 401);

        $m = MegaEvento::find($id);
        if (!$m) return response()->json(['success' => false, 'error' => 'No encontrado'], 404);
        if ((int)$m->ong_id !== (int)$ongId) return response()->json(['success' => false, 'error' => 'No autorizado'], 403);

        return response()->json(['success' => true, 'mega' => $m]);
    }

    public function empresasDisponibles(Request $request)
    {
        try {
            $empresas = DB::table('empresas')
                ->select('id as empresaId', 'nombre as nombre_empresa')
                ->where('activo', true)
                ->orderBy('nombre')
                ->get();

            return response()->json(['success' => true, 'empresas' => $empresas]);
        } catch (\Exception $e) {
            return response()->json(['success' => true, 'empresas' => []]);
        }
    }

    public function tags()
    {
        return response()->json([
            'success' => true,
            'tags' => [
                'social', 'ambiental', 'educativo', 'salud',
                'cultural', 'deportivo', 'tecnologico', 'recaudacion',
                'voluntariado', 'inclusion'
            ]
        ]);
    }

    public function estados()
    {
        return response()->json([
            'success' => true,
            'estados' => ['borrador', 'publicado', 'cancelado']
        ]);
    }
}
