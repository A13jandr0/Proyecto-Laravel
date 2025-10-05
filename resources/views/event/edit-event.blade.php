<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>UNI2 • Editar evento</title>

  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

  <script>window.API_BASE = @json(env('FRONT_API_BASE', url('/')));</script>

  <style>
    /* pega aquí TODOS los estilos de tu versión profesional (variables, animaciones, inputs, etc.) */
    #map{height:280px}
  </style>
</head>
<body>
  <header class="header-professional">
    <div class="max-w-4xl mx-auto flex items-center gap-4 px-6 py-4">
      <button id="btnBack" class="back-btn-professional">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M15.41 7.41L14 6l-6 6 6 6 1.41-1.41L10.83 12z"/></svg>
      </button>
      <h1 class="font-bold text-xl text-gray-800 flex-1">Editar evento</h1>
    </div>
  </header>

  <main class="max-w-4xl mx-auto p-6">
    <div id="notificacion" class="fixed top-4 right-4 z-50 opacity-0 transition-opacity duration-300">
      <div class="notification-professional">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
        <span id="noti-text"></span>
      </div>
    </div>

    {{-- Formulario completo tal cual tu HTML --}}
    {!! '<form id="formEditarEvento" class="form-container p-8 space-y-8" enctype="multipart/form-data"> … </form>' !!}
  </main>

  <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
  <script src="{{ asset('assets/js/config.js') }}"></script>
  <script defer src="{{ asset('scripts/events/edit-event.js') }}"></script>

  {{-- Tus scripts inline (animaciones + manejo de imágenes) --}}
  <script>
    // pega aquí los dos bloques JS que enviaste (setupImageHandling, previews, etc.)
  </script>
</body>
</html>
