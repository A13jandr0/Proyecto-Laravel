<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class MegaEventController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'titulo'      => ['required','string','max:255'],
            'descripcion' => ['nullable','string'],
            'estado'      => ['nullable','string'],
        ]);

        // TODO: persiste en tu tabla `mega_eventos`
        return response()->json([
            'success' => true,
            'message' => 'Mega evento creado',
            'mega'    => [
                'ong_id'      => $request->user()->id,
                'titulo'      => $request->input('titulo'),
                'descripcion' => $request->input('descripcion'),
                'estado'      => $request->input('estado','convocatoria'),
            ],
        ]);
    }

    // public function index() { ... }
}
