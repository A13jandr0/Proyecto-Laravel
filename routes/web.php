<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes (VISTAS)
|--------------------------------------------------------------------------
*/

Route::view('/',                  'auth.login')->name('login');
Route::view('/register/user',    'auth.register-user-ext')->name('register.user');
Route::view('/register/ong',     'auth.register-ong')->name('register.ong');
Route::view('/register/empresa', 'auth.register-empresa')->name('register.empresa');

// Homes
Route::view('/home-publico', 'pages.home-publico')->name('home.publico');
Route::view('/home-ong',     'pages.home-ong')->name('home.ong');

// Dashboard de eventos
Route::view('/dashboard/eventos', 'pages.event.dashboard-eventos')->name('dashboard.eventos');

// Gestión de eventos
Route::view('/eventos/crear',   'event.create-event')->name('event.create');
Route::view('/eventos/editar',  'event.edit-event')->name('event.edit');
Route::view('/eventos/detalle', 'event.detalle-evento')->name('event.detalle');

// Mega-eventos (opcional)
Route::view('/mega-eventos/crear',  'event.create-mega-event')->name('mega.create');
Route::view('/mega-eventos',        'event.list-mega-events')->name('mega.index');
Route::view('/mega-eventos/detalle','event.detalle-mega-event')->name('mega.detalle');

// Perfil
Route::get('/perfil', function () {
    return view()->exists('pages.profile.perfil')
        ? view('pages.profile.perfil')
        : redirect()->route('home.publico');
})->name('profile.perfil');

// Fallback
Route::fallback(fn () => redirect()->route('login'));
