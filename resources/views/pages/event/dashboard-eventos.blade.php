{{-- resources/views/pages/event/dashboard-eventos.blade.php --}}
@extends('layouts.adminlte')

@section('title','UNI2 • Dashboard de eventos')
@section('page_title','Dashboard de eventos')
@section('page_subtitle','Resumen, KPIs y visualizaciones de todos los eventos')

@push('head')
  <meta name="api-base" content="{{ config('app.url') ?? request()->getSchemeAndHttpHost() }}">
  {{-- Chart.js 4 (puedes servirlo local si lo prefieres, pero esto no afecta AdminLTE) --}}
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
  {{-- (Opcional) estilos propios mínimos para widgets; todo lo demás lo da AdminLTE --}}
  <style>
    .kpi{background:#fff;border:1px solid #e5e7eb;border-radius:1rem;padding:1rem;
         display:grid;grid-template-columns:auto 100px;gap:.75rem;align-items:center;
         box-shadow:0 6px 18px rgba(2,6,23,.06)}
    .kpi .label{font-size:.72rem;color:#6b7280;font-weight:700;text-transform:uppercase;letter-spacing:.06em}
    .kpi .value{font-size:1.85rem;font-weight:800;color:#111827;line-height:1}
    .delta{display:inline-flex;gap:.35rem;align-items:center;font-weight:700;font-size:.72rem;padding:.25rem .5rem;border-radius:.6rem}
    .delta.up{background:rgba(16,185,129,.12);color:#10b981}
    .delta.down{background:rgba(239,68,68,.12);color:#ef4444}
    .event-card{background:#fff;border:1px solid #e5e7eb;border-radius:1rem;overflow:hidden;display:flex;flex-direction:column;box-shadow:0 8px 28px rgba(2,6,23,.06)}
    .event-cover{width:100%;height:140px;background:#f3f4f6;object-fit:cover}
    .event-body{padding:.9rem}
    .event-title{font-weight:800;color:#111827;font-size:1rem;line-height:1.25;margin-bottom:.25rem}
    .event-meta{font-size:.8rem;color:#6b7280}
    .badge{display:inline-flex;align-items:center;gap:.35rem;padding:.25rem .6rem;border-radius:9999px;font-size:.7rem;font-weight:700}
    .b-pub{background:#dcfce7;color:#166534}
    .b-bor{background:#fef9c3;color:#854d0e}
    .b-can{background:#fee2e2;color:#991b1b}
  </style>
@endpush

@section('content')
  <div class="container-fluid p-0">

    {{-- KPIs --}}
    <section class="row">
      <div class="col-sm-6 col-xl-3 mb-3">
        <div class="kpi">
          <div>
            <div class="label">Eventos</div>
            <div class="d-flex align-items-center gap-2 mt-1">
              <div id="kpiTotal" class="value">—</div>
              <span id="kpiTotalDelta" class="delta d-none"><i class="fas fa-arrow-trend-up"></i><span></span></span>
            </div>
          </div>
          <canvas id="sparkTotal"></canvas>
        </div>
      </div>
      <div class="col-sm-6 col-xl-3 mb-3">
        <div class="kpi">
          <div>
            <div class="label">Publicados</div>
            <div class="d-flex align-items-center gap-2 mt-1">
              <div id="kpiPub" class="value">—</div>
              <span id="kpiPubDelta" class="delta d-none"><i class="fas fa-arrow-trend-up"></i><span></span></span>
            </div>
          </div>
          <canvas id="sparkPub"></canvas>
        </div>
      </div>
      <div class="col-sm-6 col-xl-3 mb-3">
        <div class="kpi">
          <div>
            <div class="label">Borradores</div>
            <div class="d-flex align-items-center gap-2 mt-1">
              <div id="kpiBor" class="value">—</div>
              <span id="kpiBorDelta" class="delta d-none"><i class="fas fa-arrow-trend-down"></i><span></span></span>
            </div>
          </div>
          <canvas id="sparkBor"></canvas>
        </div>
      </div>
      <div class="col-sm-6 col-xl-3 mb-3">
        <div class="kpi">
          <div>
            <div class="label">Cancelados</div>
            <div class="d-flex align-items-center gap-2 mt-1">
              <div id="kpiCan" class="value">—</div>
              <span id="kpiCanDelta" class="delta d-none"><i class="fas fa-arrow-trend-up"></i><span></span></span>
            </div>
          </div>
          <canvas id="sparkCan"></canvas>
        </div>
      </div>
    </section>

    {{-- Filtros --}}
    <section class="card card-outline card-light mb-3">
      <div class="card-body">
        <div class="row">
          <div class="col-md-4 mb-2">
            <label class="text-muted small font-weight-bold">Estado</label>
            <select id="filtroEstado" class="form-control">
              <option value="todos">Todos</option>
              <option value="publicado">Publicado</option>
              <option value="borrador">Borrador</option>
              <option value="cancelado">Cancelado</option>
            </select>
          </div>
          <div class="col-md-8 mb-2">
            <label class="text-muted small font-weight-bold">Buscar</label>
            <input id="filtroTexto" class="form-control" placeholder="Título, ciudad, tipo…">
          </div>
        </div>
      </div>
    </section>

    {{-- Gráficas --}}
    <section class="row">
      <div class="col-xl-4 mb-3">
        <div class="card card-outline">
          <div class="card-body">
            <h6 class="mb-1 font-weight-bold">Eventos por mes</h6>
            <small class="text-muted d-block mb-2">Últimos 12 meses</small>
            <div style="height:200px"><canvas id="chEventosMes"></canvas></div>
          </div>
        </div>
      </div>
      <div class="col-xl-4 mb-3">
        <div class="card card-outline">
          <div class="card-body">
            <h6 class="mb-1 font-weight-bold">Distribución por tipo</h6>
            <small class="text-muted d-block mb-2">Top tipos de evento</small>
            <div style="height:200px"><canvas id="chTipos"></canvas></div>
          </div>
        </div>
      </div>
      <div class="col-xl-4 mb-3">
        <div class="card card-outline">
          <div class="card-body">
            <h6 class="mb-1 font-weight-bold">Estados</h6>
            <small class="text-muted d-block mb-2">Publicado / Borrador / Cancelado</small>
            <div style="height:200px"><canvas id="chEstados"></canvas></div>
          </div>
        </div>
      </div>

      <div class="col-xl-4 mb-3">
        <div class="card card-outline">
          <div class="card-body">
            <h6 class="mb-1 font-weight-bold">Top ciudades</h6>
            <small class="text-muted d-block mb-2">Ubicaciones más frecuentes</small>
            <div style="height:200px"><canvas id="chCiudades"></canvas></div>
          </div>
        </div>
      </div>
      <div class="col-xl-4 mb-3">
        <div class="card card-outline">
          <div class="card-body">
            <h6 class="mb-1 font-weight-bold">Capacidad total por mes</h6>
            <small class="text-muted d-block mb-2">Suma de capacidad_max</small>
            <div style="height:200px"><canvas id="chCapacidadMes"></canvas></div>
          </div>
        </div>
      </div>
      <div class="col-xl-4 mb-3">
        <div class="card card-outline">
          <div class="card-body">
            <h6 class="mb-1 font-weight-bold">Ocupación por evento</h6>
            <small class="text-muted d-block mb-2">voluntarios_count / capacidad_max (Top 10)</small>
            <div style="height:200px"><canvas id="chOcupacion"></canvas></div>
          </div>
        </div>
      </div>
    </section>

    {{-- Tarjetas de eventos --}}
    <section class="card card-outline">
      <div class="card-body">
        <div id="cardsContainer" class="row">
          <div class="col-12 text-center text-muted py-4" id="loader">Cargando…</div>
        </div>
      </div>
    </section>

  </div>
@endsection

@push('body')
  <script type="module" src="{{ asset('scripts/dashboard-eventos.js') }}"></script>
@endpush
