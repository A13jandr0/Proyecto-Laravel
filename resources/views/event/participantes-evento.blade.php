@extends('layouts.app')
@section('title','Participantes del evento')

@section('content')
  <div class="max-w-6xl mx-auto px-4 py-6">
    <h1 class="text-2xl font-bold mb-4">Participantes</h1>

    <div id="mensajeContainer" class="text-sm text-gray-600 mb-4"></div>

    <section id="metricasContainer" class="hidden bg-white rounded p-4 mb-4 shadow">
      <div class="grid md:grid-cols-3 gap-4">
        <div><strong>Inscritos:</strong> <span id="totalInscritos"></span></div>
        <div><strong>Asistentes:</strong> <span id="totalAsistentes"></span></div>
        <div><strong>% Asistencia:</strong> <span id="porcentajeAsistencia"></span></div>
      </div>
    </section>

    <section id="participantesContainer" class="hidden bg-white rounded p-4 shadow">
      <table class="w-full">
        <thead>
          <tr class="text-left border-b">
            <th class="py-2 px-4">#</th>
            <th class="py-2 px-4">Integrante ID</th>
            <th class="py-2 px-4">Tipo</th>
            <th class="py-2 px-4">Asistencia</th>
          </tr>
        </thead>
        <tbody id="participantesBody"></tbody>
      </table>
    </section>

    <div class="mt-6">
      <button id="volverBtn" class="px-4 py-2 rounded bg-gray-200 hover:bg-gray-300">Volver</button>
    </div>
  </div>
@endsection

@section('scripts')
  <script src="/assets/js/events/participantes-evento.js"></script>
@endsection
