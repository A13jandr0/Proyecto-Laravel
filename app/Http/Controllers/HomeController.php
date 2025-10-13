<?php

namespace App\Http\Controllers;

class HomeController extends Controller
{
    public function publico() { return view('pages.home-publico'); }
    public function ong()     { return view('pages.home-ong'); }
}
