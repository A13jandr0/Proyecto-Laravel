<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEventRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EventController extends Controller
{
    public function create()
    {
        // Solo ONG deberían poder ver esta página (aplica middleware o Gate)
        return view('events.create');
    }

    public function store(StoreEventRequest $request)
    {
        // Decodificar campos JSON
        $locacion        = json_decode($request->input('locacion', '{}'), true);
        $patrocinadores  = json_decode($request->input('patrocinadores', '[]'), true);
        $auspiciadores   = json_decode($request->input('auspiciadores', '[]'), true);
        $invitados       = json_decode($request->input('invitados', '[]'), true);

        // Guardar evento (simulación; reemplaza con tu modelo)
        $eventoId = rand(1000, 9999);

        // Guardar imágenes si vienen
        $paths = [];
        if ($request->hasFile('imagenesPromocionales')) {
            foreach ($request->file('imagenesPromocionales') as $file) {
                $paths[] = $file->store('public/eventos');
            }
        }

        // Retorno tipo API esperado por el front
        return response()->json([
            'success' => true,
            'evento'  => [
                'id' => $eventoId,
                'titulo' => $request->titulo,
                'fechaInicio' => $request->fechaInicio,
                'fechaFinal'  => $request->fechaFinal,
                'estado' => $request->estado,
                'imagenes' => $paths,
                'locacion' => $locacion,
                'patrocinadores' => $patrocinadores,
                'auspiciadores'  => $auspiciadores,
                'invitados'      => $invitados,
            ],
        ]);
    }
}
