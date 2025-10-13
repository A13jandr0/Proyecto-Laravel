{{-- resources/views/event/create-event.blade.php --}}
@extends('layouts.dashboard')

@section('title','UNI2 • Crear evento')
@section('page_title','Crear evento')
@section('page_subtitle','Comparte tu evento con la comunidad')

@section('header_actions')
  <a href="{{ route('home.ong') }}" class="px-3 py-1.5 rounded-lg text-sm bg-gray-100 hover:bg-gray-200">Volver</a>
  <button type="submit" form="createEventJsonForm" class="px-4 py-2 rounded-lg text-white bg-indigo-600 hover:bg-indigo-700">
    Publicar evento
  </button>
@endsection

@push('head')
  {{-- Base de la API para el front (ajusta si usas otro host/puerto) --}}
  <meta name="api-base" content="{{ config('app.url') ?? 'http://localhost:8000' }}">

  {{-- Config del API en el front --}}
  <script src="{{ asset('assets/js/config.js') }}"></script>

  {{-- Leaflet CSS --}}
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>

  <style>
    #map{height:280px}
    .card{@apply bg-white rounded-xl shadow-sm border border-gray-200}
  </style>
@endpush

@section('content')
  {{-- Barra progreso móvil --}}
  <div class="sm:hidden card p-3 mb-4">
    <div class="w-full bg-gray-200 rounded-full h-2">
      <div id="progressBar" class="h-2 rounded-full bg-indigo-500 transition-all" style="width:0%"></div>
    </div>
  </div>

  <form id="createEventJsonForm" class="space-y-6" enctype="multipart/form-data" autocomplete="off">
    {{-- Información básica --}}
    <section class="card p-5">
      <div class="flex items-center gap-3 mb-4">
        <span class="w-9 h-9 rounded-full bg-indigo-100 text-indigo-600 flex items-center justify-center">
          <i class="fa-solid fa-circle-info"></i>
        </span>
        <div>
          <h3 class="font-semibold">Información básica</h3>
          <p class="text-xs text-gray-500">Datos principales de tu evento</p>
        </div>
      </div>

      <div class="space-y-5">
        <div>
          <label for="titulo" class="block text-sm font-medium text-gray-700 mb-1">Título del evento *</label>
          <input id="titulo" required placeholder="¿Cómo se llama tu evento?"
                 class="w-full rounded-lg border border-gray-300 px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-indigo-500">
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Imágenes promocionales</label>
          <label for="imagenesPromocionales"
                 class="flex flex-col items-center justify-center gap-3 rounded-xl border-2 border-dashed border-gray-300 bg-gray-50 px-6 py-8 text-center cursor-pointer hover:bg-indigo-50">
            <i class="fa-regular fa-images text-3xl text-indigo-500"></i>
            <div class="text-sm">Arrastra tus imágenes aquí o <span class="font-medium">haz clic</span></div>
            <input id="imagenesPromocionales" name="imagenesPromocionales" type="file" accept="image/*" multiple class="hidden">
          </label>
          <div id="previewContainer" class="mt-3 flex flex-wrap gap-3"></div>
        </div>

        <div>
          <label for="descripcion" class="block text-sm font-medium text-gray-700 mb-1">Descripción</label>
          <textarea id="descripcion" rows="4" placeholder="Describe tu evento…"
                    class="w-full rounded-lg border border-gray-300 px-4 py-2.5 resize-none focus:outline-none focus:ring-2 focus:ring-indigo-500"></textarea>
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
          <div>
            <label for="fechaInicio" class="block text-sm font-medium text-gray-700 mb-1">Fecha y hora de inicio *</label>
            <input id="fechaInicio" type="datetime-local" required
                   class="w-full rounded-lg border border-gray-300 px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-indigo-500">
          </div>
          <div>
            <label for="fechaFinal" class="block text-sm font-medium text-gray-700 mb-1">Fecha y hora de finalización</label>
            <input id="fechaFinal" type="datetime-local"
                   class="w-full rounded-lg border border-gray-300 px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-indigo-500">
          </div>
        </div>
      </div>
    </section>

    {{-- Ubicación --}}
    <section class="card p-5">
      <div class="flex items-center gap-3 mb-4">
        <span class="w-9 h-9 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center">
          <i class="fa-solid fa-location-dot"></i>
        </span>
        <div>
          <h3 class="font-semibold">Ubicación</h3>
          <p class="text-xs text-gray-500">Haz clic en el mapa para marcar el lugar</p>
        </div>
      </div>

      <div class="space-y-4">
        <div id="map" class="rounded-xl shadow-sm ring-1 ring-gray-200 overflow-hidden"></div>
        <input type="hidden" id="lat" name="lat">
        <input type="hidden" id="lng" name="lng">

        <div>
          <label for="locacion" class="block text-sm font-medium text-gray-700 mb-1">Dirección</label>
          <input id="locacion" required readonly
                 placeholder="Se llenará al seleccionar en el mapa"
                 class="w-full rounded-lg border border-gray-300 bg-gray-50 px-4 py-2.5">
          <p id="ciudadInfo" class="mt-1 text-xs text-gray-600 font-medium"></p>
        </div>
      </div>
    </section>

    {{-- Detalles del evento --}}
    <section class="card p-5">
      <div class="flex items-center gap-3 mb-4">
        <span class="w-9 h-9 rounded-full bg-sky-100 text-sky-600 flex items-center justify-center">
          <i class="fa-solid fa-gear"></i>
        </span>
        <div>
          <h3 class="font-semibold">Detalles del evento</h3>
          <p class="text-xs text-gray-500">Configuración y características</p>
        </div>
      </div>

      <div class="grid gap-4 sm:grid-cols-2">
        <div>
          <label for="tipoEvento" class="block text-sm font-medium text-gray-700 mb-1">Tipo de evento *</label>
          <select id="tipoEvento" required
                  class="w-full rounded-lg border border-gray-300 px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-indigo-500">
            <option value="" disabled selected>Selecciona una categoría</option>
            <option value="conferencia">Conferencia</option>
            <option value="taller">Taller</option>
            <option value="seminario">Seminario</option>
            <option value="capacitacion">Capacitación</option>
            <option value="voluntariado">Voluntariado</option>
            <option value="cultural">Cultural</option>
            <option value="deportivo">Deportivo</option>
            <option value="otro">Otro</option>
          </select>
        </div>

        <div>
          <label for="capacidadMaxima" class="block text-sm font-medium text-gray-700 mb-1">Capacidad máxima</label>
          <input id="capacidadMaxima" type="number" min="1" placeholder="Ej: 120"
                 class="w-full rounded-lg border border-gray-300 px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-indigo-500">
        </div>

        <div>
          <label for="estado" class="block text-sm font-medium text-gray-700 mb-1">Estado</label>
          <select id="estado" class="w-full rounded-lg border border-gray-300 px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-indigo-500">
            <option value="borrador">Borrador</option>
            <option value="publicado">Publicado</option>
            <option value="cancelado">Cancelado</option>
          </select>
        </div>

        <div>
          <label for="fechaLimiteInscripcion" class="block text-sm font-medium text-gray-700 mb-1">Límite de inscripción</label>
          <input id="fechaLimiteInscripcion" type="datetime-local"
                 class="w-full rounded-lg border border-gray-300 px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-indigo-500">
        </div>
      </div>

      <div class="mt-4 bg-gray-50 rounded-lg p-3">
        <label class="flex items-center gap-3">
          <input id="inscripcionAbierta" type="checkbox" checked
                 class="h-5 w-5 text-indigo-600 rounded border-gray-300 focus:ring-indigo-600 focus:ring-2">
          <div>
            <span class="text-sm font-medium text-gray-700">Inscripción abierta</span>
            <p class="text-xs text-gray-500">Los usuarios podrán inscribirse automáticamente</p>
          </div>
        </label>
      </div>
    </section>

    <div id="result" class="text-center text-sm font-medium"></div>
  </form>
@endsection

@push('body')
  {{-- Leaflet JS --}}
  <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

  {{-- Barra de progreso simple --}}
  <script>
    function updateProgress(){
      const form = document.getElementById('createEventJsonForm');
      const req  = form.querySelectorAll('input[required],select[required],textarea[required]');
      let filled=0; req.forEach(el=>{ if((el.value||'').trim()!=='') filled++; });
      const pct = Math.round((filled/req.length)*100) || 0;
      document.getElementById('progressBar')?.style.setProperty('width', pct+'%');
    }
    document.getElementById('createEventJsonForm').addEventListener('input',updateProgress);
    document.getElementById('createEventJsonForm').addEventListener('change',updateProgress);
    updateProgress();
  </script>

  {{-- Lógica para crear evento (usa Bearer token, mapa, CORS, etc.) --}}
  <script defer src="{{ asset('scripts/events/create-event.js') }}"></script>
@endpush
