<?php

namespace App\Http\Controllers;

class EventController extends Controller
{
    public function create()     { return view('event.create-event'); }
    public function createMega() { return view('event.create-mega'); } // crea esta vista si la usas
}
