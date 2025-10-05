<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

// Si tienes un modelo Evento real, úsalo aquí
// use App\Models\Evento;

class EventController extends Controller
{
    public function store(Request $request)
    {
        $user = $request->user(); // Usuario autenticado por Sanctum

        // Solo ONG puede crear
        if (! $user || strtoupper($user->tipo_usuario ?? '') !== 'ONG') {
            return response()->json([
                'success' => false,
                'error'   => 'Solo una ONG autenticada puede crear eventos.'
            ], 403);
        }

        // Validación
        $data = $request->validate([
            'titulo'                   => ['required', 'string', 'max:255'],
            'descripcion'              => ['nullable', 'string', 'max:5000'],
            'fechaInicio'              => ['required', 'date'],
            'fechaFinal'               => ['nullable', 'date', 'after_or_equal:fechaInicio'],
            'locacion'                 => ['required', 'string'], // JSON string {direccion, ciudad, tipoLocacion}
            'tipoEvento'               => ['required', 'string', 'max:50'],
            'ongId'                    => ['required', 'integer'],
            'capacidadMaxima'          => ['nullable', 'integer', 'min:1'],
            'inscripcionAbierta'       => ['required', 'in:0,1'],
            'fechaLimiteInscripcion'   => ['nullable', 'date', 'before_or_equal:fechaInicio'],
            'estado'                   => ['nullable', 'string', 'max:50'], // borrador|publicado|cancelado ...
            'lat'                      => ['required', 'numeric'],
            'lng'                      => ['required', 'numeric'],
            'patrocinadores'           => ['nullable', 'string'], // JSON array de ids
            'auspiciadores'            => ['nullable', 'string'], // JSON array de ids
            'invitados'                => ['nullable', 'string'], // JSON array de ids
            'imagenesPromocionales.*'  => ['nullable', 'image', 'max:10240'], // 10MB c/u
        ]);

        // Parse locación JSON (string)
        $locacion = json_decode($data['locacion'], true);
        if (!is_array($locacion)) {
            throw ValidationException::withMessages(['locacion' => 'Formato de locación inválido.']);
        }

        // Manejo de imágenes
        $imagenes = [];
        if ($request->hasFile('imagenesPromocionales')) {
            foreach ($request->file('imagenesPromocionales') as $img) {
                $path = $img->store('public/eventos'); // storage/app/public/eventos
                $imagenes[] = [
                    'path' => $path,
                    'url'  => asset(Storage::url($path)), // /storage/eventos/xxx.jpg
                ];
            }
        }

        // Guardar en BD (adapta a tu modelo/campos reales)
        // $evento = Evento::create([
        //     'titulo'         => $data['titulo'],
        //     'descripcion'    => $data['descripcion'] ?? null,
        //     'fecha_inicio'   => $data['fechaInicio'],
        //     'fecha_final'    => $data['fechaFinal'] ?? null,
        //     'tipo_evento'    => $data['tipoEvento'],
        //     'estado'         => $data['estado'] ?? 'borrador',
        //     'capacidad_max'  => $data['capacidadMaxima'] ?? null,
        //     'inscripcion_abierta' => (int)$data['inscripcionAbierta'] === 1,
        //     'fecha_limite_inscripcion' => $data['fechaLimiteInscripcion'] ?? null,
        //     'locacion_json'  => $data['locacion'],
        //     'lat'            => $data['lat'],
        //     'lng'            => $data['lng'],
        //     'ong_id'         => $data['ongId'],
        //     'imagenes_json'  => json_encode($imagenes),
        // ]);

        // Para que funcione sin modelo, simulamos respuesta:
        $evento = [
            'id'        => random_int(1000, 999999),
            'titulo'    => $data['titulo'],
            'tipo'      => $data['tipoEvento'],
            'estado'    => $data['estado'] ?? 'borrador',
            'ong_id'    => (int)$data['ongId'],
            'locacion'  => $locacion,
            'lat'       => (float)$data['lat'],
            'lng'       => (float)$data['lng'],
            'imagenes'  => $imagenes,
            'created_at'=> now()->toDateTimeString(),
        ];

        // Relaciones N-M (patro, auspi, invitados) — guarda según tus tablas pivote
        // ej: $evento->patrocinadores()->sync(json_decode($data['patrocinadores'] ?? '[]', true));

        return response()->json([
            'success' => true,
            'message' => 'Evento creado correctamente.',
            'evento'  => $evento,
        ], 201);
    }

    // ======= OPCIONALES para poblar selects del formulario =======

    public function empresasDisponibles(Request $request)
    {
        // Reemplaza con consulta real de empresas
        return response()->json([
            'success'  => true,
            'empresas' => [
                ['id' => 1, 'nombre' => 'Acme Corp',   'avatar' => null],
                ['id' => 2, 'nombre' => 'Globex S.A.', 'avatar' => null],
            ],
        ]);
    }

    public function invitadosDisponibles(Request $request)
    {
        // Reemplaza con consulta real de invitados
        return response()->json([
            'success'   => true,
            'invitados' => [
                ['invitadoID' => 10, 'nombres' => 'Ana',  'apellidos' => 'Pérez', 'avatar' => null],
                ['invitadoID' => 11, 'nombres' => 'Luis', 'apellidos' => 'Rojas', 'avatar' => null],
            ],
        ]);
    }
}
