{{-- resources/views/event/edit-event.blade.php --}}
@extends('layouts.dashboard')

@section('title','UNI2 • Editar evento')
@section('page_title','Editar evento')
@section('page_subtitle','Actualiza la información de tu evento')

@section('header_actions')
  <a href="{{ route('home.ong') }}" class="px-3 py-1.5 rounded-lg text-sm bg-gray-100 hover:bg-gray-200">Cancelar</a>
  <button type="submit" form="editEventForm" class="px-4 py-2 rounded-lg text-white bg-indigo-600 hover:bg-indigo-700">
    Guardar cambios
  </button>
@endsection

@push('head')
  <meta name="api-base" content="{{ config('app.url') ?? request()->getSchemeAndHttpHost() }}">
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
  <style>#map{height:280px}.card{@apply bg-white rounded-xl shadow-sm border border-gray-200}</style>
@endpush

@section('content')
  <form id="editEventForm" class="space-y-6" enctype="multipart/form-data">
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

        <div class="grid gap-4 md:grid-cols-2">
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Imágenes promocionales (reemplazan las actuales)</label>
            <label for="imagenesPromocionales"
                   class="flex flex-col items-center justify-center gap-3 rounded-xl border-2 border-dashed border-gray-300 bg-gray-50 px-6 py-8 text-center cursor-pointer hover:bg-indigo-50">
              <i class="fa-regular fa-images text-3xl text-indigo-500"></i>
              <div class="text-sm">Selecciona archivos…</div>
              <input id="imagenesPromocionales" name="imagenesPromocionales[]" type="file" accept="image/*" multiple class="hidden">
            </label>
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Acciones de imágenes</label>
            <label class="inline-flex items-center gap-2 bg-gray-50 px-3 py-2 rounded-lg border">
              <input id="eliminarImagenes" type="checkbox" class="h-4 w-4">
              <span class="text-sm">Eliminar imágenes actuales</span>
            </label>
          </div>
        </div>

        <div id="previewContainer" class="mt-3 flex flex-wrap gap-3"></div>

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
          <p class="text-xs text-gray-500">Si no cambias el mapa, se mantiene la ubicación actual</p>
        </div>
      </div>

      <div class="space-y-4">
        <div id="map" class="rounded-xl shadow-sm ring-1 ring-gray-200 overflow-hidden"></div>
        <input type="hidden" id="lat" name="lat">
        <input type="hidden" id="lng" name="lng">

        <div>
          <label for="locacion" class="block text-sm font-medium text-gray-700 mb-1">Dirección</label>
          <input id="locacion" required readonly
                 placeholder="Se llenará al seleccionar en el mapa o se conservará la actual"
                 class="w-full rounded-lg border border-gray-300 bg-gray-50 px-4 py-2.5">
          <p id="ciudadInfo" class="mt-1 text-xs text-gray-600 font-medium"></p>
        </div>
      </div>
    </section>

    {{-- Detalles --}}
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
            <option value="" disabled>Selecciona una categoría</option>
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
          <select id="estado"
                  class="w-full rounded-lg border border-gray-300 px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-indigo-500">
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
  <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
  <script defer src="{{ asset('scripts/events/edit-event.js') }}"></script>
@endpush
