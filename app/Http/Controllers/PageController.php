<?php

namespace App\Http\Controllers;

class PageController extends Controller
{
    // PÚBLICAS
    public function homePublico()
    {
        // Carga resources/views/event/home-publico.blade.php
        return view('event.home-publico');
    }

    public function detalleEvento($id = null)
    {
        // Carga resources/views/event/detalle-evento.blade.php
        return view('event.detalle-evento', ['id' => $id]);
    }

    public function scan()
    {
        // Carga resources/views/event/scan.blade.php
        return view('event.scan');
    }
}
