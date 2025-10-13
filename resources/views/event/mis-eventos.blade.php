{{-- resources/views/event/mis-eventos.blade.php --}}
@extends('layouts.dashboard')

@section('title','UNI2 • Mis Eventos')
@section('page_title','Mis Eventos')
@section('page_subtitle','Gestiona todos tus eventos')

@section('header_actions')
  <a href="{{ route('event.create') }}" class="px-4 py-2 rounded-lg text-white bg-indigo-600 hover:bg-indigo-700 transition">
    <i class="fa-solid fa-plus mr-2"></i> Crear evento
  </a>
@endsection

@push('head')
  <style>
    .card { @apply bg-white rounded-xl shadow-sm border border-gray-200; }
    .line-clamp-1 { overflow: hidden; display: -webkit-box; -webkit-line-clamp: 1; -webkit-box-orient: vertical; }
    .line-clamp-2 { overflow: hidden; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; }
    @keyframes fade-in {
      from { opacity: 0; transform: translateY(-10px); }
      to { opacity: 1; transform: translateY(0); }
    }
    .animate-fade-in { animation: fade-in 0.3s ease-out; }
  </style>
@endpush

@section('content')
  {{-- Filtros y búsqueda --}}
  <div class="card p-4 mb-6">
    <div class="flex flex-col sm:flex-row gap-4">
      <div class="flex-1">
        <div class="relative">
          <input type="text" id="searchInput" placeholder="Buscar eventos..."
                 class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
          <i class="fa-solid fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
        </div>
      </div>
      
      <div class="flex gap-2">
        <select id="filtroEstado" class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
          <option value="">Todos los estados</option>
          <option value="publicado">Publicados</option>
          <option value="borrador">Borradores</option>
          <option value="cancelado">Cancelados</option>
        </select>

        <select id="filtroTipo" class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
          <option value="">Todos los tipos</option>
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
    </div>
  </div>

  {{-- Grid de eventos --}}
  <div id="eventosContainer" class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
    {{-- Los eventos se cargarán aquí con JavaScript --}}
    <div class="col-span-full text-center py-12">
      <i class="fa-solid fa-spinner fa-spin text-4xl text-indigo-500 mb-4"></i>
      <p class="text-gray-600">Cargando eventos...</p>
    </div>
  </div>
@endsection

@push('body')
  <script defer src="{{ asset('scripts/events/list-events.js') }}"></script>
  
  <script>
    // Filtros en tiempo real (opcional, para mejorar UX)
    document.addEventListener('DOMContentLoaded', function() {
      const searchInput = document.getElementById('searchInput');
      const filtroEstado = document.getElementById('filtroEstado');
      const filtroTipo = document.getElementById('filtroTipo');

      // Aquí puedes agregar lógica adicional de filtrado si lo deseas
      // Por ahora, los eventos se cargan desde la API
    });
  </script>
@endpush