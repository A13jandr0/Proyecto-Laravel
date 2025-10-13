{{-- resources/views/components/stats-evento.blade.php --}}
<section id="stats-container" class="mt-8 card p-6 rounded-2xl">
  <h2 class="text-xl font-bold mb-4">Estadísticas del evento</h2>

  <div id="stats-evento" class="mb-6">
    <h3 id="stats-titulo" class="text-lg font-semibold"></h3>
    <p class="text-sm text-gray-700"><strong>Fecha de inicio:</strong> <span id="stats-fechaInicio"></span></p>
    <p class="text-sm text-gray-700"><strong>Estado:</strong> <span id="stats-estado"></span></p>
  </div>

  <div id="stats-participacion" class="mb-6">
    <h3 class="font-semibold">Participación</h3>
    <p class="text-sm"><strong>Total inscritos:</strong> <span id="stats-totalInscritos">0</span></p>
    <p class="text-sm"><strong>Total asistentes:</strong> <span id="stats-totalAsistentes">0</span></p>
    <p class="text-sm"><strong>% de asistencia:</strong> <span id="stats-porcentajeAsistencia">0</span>%</p>
    <p class="text-sm"><strong>Capacidad máxima:</strong> <span id="stats-capacidadMaxima">–</span></p>
    <p class="text-sm"><strong>Espacios disponibles:</strong> <span id="stats-espaciosDisponibles">–</span></p>
    <div class="mt-2">
      <strong>Participantes por tipo:</strong>
      <ul id="stats-participantesPorTipo" class="list-disc list-inside text-sm"></ul>
    </div>
  </div>

  <div id="stats-contenido" class="mb-6">
    <h3 class="font-semibold">Contenido</h3>
    <p class="text-sm"><strong>Total imágenes:</strong> <span id="stats-totalImagenes">0</span></p>
    <div class="mt-2">
      <strong>Imágenes por tipo:</strong>
      <ul id="stats-tiposImagenes" class="list-disc list-inside text-sm"></ul>
    </div>
  </div>

  <div id="stats-empresas">
    <h3 class="font-semibold">Empresas</h3>
    <p class="text-sm"><strong>Patrocinadoras:</strong> <span id="stats-totalPatrocinadoras">0</span></p>
    <p class="text-sm"><strong>Auspiciadoras:</strong> <span id="stats-totalAuspiciadoras">0</span></p>
  </div>
</section>
