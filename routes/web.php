<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Estas rutas renderizan las vistas Blade del frontend de UNI2.
| La autenticación real y tokens se manejan vía API (routes/api.php).
|
*/

// ===== LOGIN =====
Route::view('/', 'auth.login')->name('login');

// ===== REGISTROS =====
// Formulario de registro para usuario individual
Route::view('/register/user', 'auth.register-user-ext')->name('register.user');

// Formulario de registro para ONG
Route::view('/register/ong', 'auth.register-ong')->name('register.ong');

// Formulario de registro para empresa
Route::view('/register/empresa', 'auth.register-empresa')->name('register.empresa');

// ===== HOMES =====
// Pantalla pública de eventos
Route::view('/home-publico', 'pages.home-publico')->name('home.publico');

// Dashboard principal para ONG
Route::view('/home-ong', 'pages.home-ong')->name('home.ong');

// ===== CREACIÓN DE EVENTOS =====
// Solo accesibles desde el frontend; la lógica de guardado vive en la API
Route::view('/eventos/crear', 'event.create-event')->name('event.create');
Route::view('/mega-eventos/crear', 'event.create-mega')->name('mega.create');

// ===== PERFIL DE USUARIO =====
// Si existe la vista de perfil personalizada, se carga; si no, redirige al home público
Route::get('/perfil', function () {
    if (view()->exists('pages.profile.perfil')) {
        return view('pages.profile.perfil');
    }
    return view('pages.home-publico');
})->name('profile.perfil');

// ===== REDIRECCIONES POST-LOGIN (según tipo_usuario) =====
// Esta ruta puede ser usada si el front no hace el redirect en JS
Route::get('/redirect-dashboard', function () {
    $tipo = session('tipo_usuario', 'Usuario');

    switch (strtoupper($tipo)) {
        case 'ONG':
            return redirect()->route('home.ong');
        case 'EMPRESA':
        case 'INVITADO':
        case 'INTEGRANTE EXTERNO':
        default:
            return redirect()->route('home.publico');
    }
})->name('redirect.dashboard');

// ===== FALLBACK GENERAL =====
// Cualquier ruta no definida → login
Route::fallback(fn () => redirect()->route('login'));
