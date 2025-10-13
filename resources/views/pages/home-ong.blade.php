@extends('layouts.dashboard')

@section('title','UNI2 • Home ONG')
@section('page_title','Panel de ONG')
@section('page_subtitle','Gestiona tus eventos y mega-eventos')

@section('header_actions')
  <div class="flex items-center gap-2" id="actions"></div>
@endsection

@push('head')
  <meta name="api-base" content="{{ config('app.url') ?? request()->getSchemeAndHttpHost() }}">
  <script>
    (function(){
      const m = document.querySelector('meta[name="api-base"]');
      if (m && m.content) window.API_BASE_URL = m.content.replace(/\/+$/, '');
    })();
  </script>
@endpush

@section('content')
  <div class="mb-6">
    <h2 id="titulo" class="text-2xl font-bold text-gray-800">Mis Eventos</h2>
    <p class="text-sm text-gray-600 mt-1">
      Hola, <span id="orgName" class="font-semibold text-cyan-600"></span>
    </p>
  </div>

  <div class="bg-white rounded-xl shadow-sm p-4 mb-6">
    <div class="grid gap-4 md:grid-cols-4">
      {{-- ✅ NUEVO: Filtro "Ver" que tu JS espera como #verSelect --}}
      <div>
        <label class="block text-xs font-semibold mb-2">Ver</label>
        <select id="verSelect" class="w-full rounded-lg border-gray-300">
          <option value="todos" selected>Todos</option>
          <option value="eventos">Eventos</option>
          <option value="mega">Mega eventos</option>
        </select>
      </div>

      <div>
        <label class="block text-xs font-semibold mb-2">Estado</label>
        <select id="filtroEstado" class="w-full rounded-lg border-gray-300">
          <option value="todos" selected>Todos</option>
          <option value="borrador">Borrador</option>
          <option value="publicado">Publicado</option>
          <option value="cancelado">Cancelado</option>
        </select>
      </div>

      <div class="md:col-span-2">
        <label class="block text-xs font-semibold mb-2">Buscar</label>
        <input id="filtroTexto" placeholder="Busca por título…" class="w-full rounded-lg border-gray-300 px-3 py-2">
      </div>
    </div>
  </div>

  <div id="eventsContainer" class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
    <div class="col-span-full text-center py-8 text-gray-500">Cargando…</div>
  </div>
@endsection

@push('body')
  <script type="module" src="{{ asset('scripts/home-ong.js') }}"></script>
@endpush
