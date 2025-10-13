<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\PublicEventController;
use App\Http\Controllers\Api\EventController;
use App\Http\Controllers\Api\MegaEventController;

/*
|--------------------------------------------------------------------------
| API Routes (JSON)
|--------------------------------------------------------------------------
|
| - Públicas: listan / consultan eventos publicados
| - Protegidas: requieren Sanctum
|
*/

// ===== Públicas =====
Route::post('/auth/login',    [UserController::class, 'login']);
Route::post('/auth/register', [UserController::class, 'register']);

Route::get('/events',            [PublicEventController::class, 'index']);
Route::get('/events/buscar/{q}', [PublicEventController::class, 'search']);
Route::get('/events/{id}',       [PublicEventController::class, 'show']);

// ===== Protegidas =====
Route::middleware('auth:sanctum')->group(function () {
    // Auth / Perfil
    Route::post('/auth/logout', [UserController::class, 'logout']);
    Route::get('/users/profile',  [UserController::class, 'show']);
    Route::put('/users/profile',  [UserController::class, 'update']);
    Route::post('/users/profile', [UserController::class, 'update']);

    // Eventos (ONG)
    Route::get('/eventos',         [EventController::class, 'indexAll']);
    Route::get('/eventos/mis',     [EventController::class, 'misEventos']);
    Route::get('/eventos/{id}',    [EventController::class, 'show']);
    Route::post('/eventos',        [EventController::class, 'store']);
    Route::put('/eventos/{id}',    [EventController::class, 'update']);
    Route::post('/eventos/{id}',   [EventController::class, 'update']);
    Route::delete('/eventos/{id}', [EventController::class, 'destroy']);

    // Estadísticas
    Route::get('/eventos/{id}/estadisticas', [EventController::class, 'estadisticas']);

    // Participación
    Route::post('/eventos/{id}/participar',      [EventController::class, 'participar']);
    Route::delete('/eventos/{id}/participacion', [EventController::class, 'cancelarParticipacion'])
        ->name('eventos.cancelarParticipacion');

    // Voluntarios
    Route::get('/eventos/{id}/voluntarios', [EventController::class, 'voluntarios']);

    // Mega-eventos (si aplica)
    Route::get('/mega-eventos',           [MegaEventController::class, 'index']);
    Route::get('/mega-eventos/mis',       [MegaEventController::class, 'mis']);
    Route::post('/mega-eventos',          [MegaEventController::class, 'store']);
    Route::get('/mega-eventos/{id}',      [MegaEventController::class, 'show']);
    Route::put('/mega-eventos/{id}',      [MegaEventController::class, 'update']);
    Route::post('/mega-eventos/{id}',     [MegaEventController::class, 'update']);
    Route::delete('/mega-eventos/{id}',   [MegaEventController::class, 'destroy']);

    // Utilidades
    Route::get('/mega-eventos/utils/empresas-disponibles', [MegaEventController::class, 'empresasDisponibles']);
    Route::get('/mega-eventos/utils/tags',    [MegaEventController::class, 'tags'])->name('mega.tags');
    Route::get('/mega-eventos/utils/estados', [MegaEventController::class, 'estados'])->name('mega.estados');

    // Debug
    Route::get('/debug/whoami', [EventController::class, 'whoAmI']);
});
