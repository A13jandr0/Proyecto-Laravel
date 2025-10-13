{{-- resources/views/pages/event/dashboard-eventos.blade.php --}}
@extends('layouts.dashboard')

@section('title','UNI2 • Dashboard de eventos')
@section('page_title','Dashboard de eventos')
@section('page_subtitle','Resumen, KPIs y visualizaciones de todos los eventos')

@push('head')
  <meta name="api-base" content="{{ config('app.url') ?? request()->getSchemeAndHttpHost() }}">

  {{-- Chart.js 4 --}}
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>

  <style>
    :root{
      --card-bg:#ffffff; --card-bd:#e5e7eb; --muted:#6b7280; --title:#111827;
      --p-blue:#4f46e5; --p-cyan:#06b6d4; --p-green:#10b981; --p-amber:#f59e0b; --p-rose:#ef4444;
    }

    /* ===== KPIs tipo widget ===== */
    .kpi{
      background:var(--card-bg); border:1px solid var(--card-bd); border-radius:1rem;
      padding:1rem; display:grid; grid-template-columns:auto 80px; gap:.75rem; align-items:center;
      box-shadow:0 6px 18px rgba(2,6,23,.06);
    }
    .kpi .label{font-size:.72rem; color:var(--muted); font-weight:700; text-transform:uppercase; letter-spacing:.06em}
    .kpi .value{font-size:1.85rem; font-weight:800; color:var(--title); line-height:1}
    .delta{display:inline-flex; gap:.35rem; align-items:center; font-weight:700; font-size:.72rem; padding:.25rem .5rem; border-radius:.6rem}
    .delta.up{background:rgba(16,185,129,.12); color:var(--p-green)}
    .delta.down{background:rgba(239,68,68,.12); color:var(--p-rose)}
    .kpi canvas{width:100%!important; height:46px!important}

    /* ===== Cards de gráfico ===== */
    .chart-card{
      background:var(--card-bg); border:1px solid var(--card-bd); border-radius:1rem; padding:1rem;
      box-shadow:0 8px 28px rgba(2,6,23,.06)
    }
    .chart-title{font-size:.92rem; font-weight:800; color:var(--title); margin-bottom:.2rem}
    .chart-sub{font-size:.76rem; color:var(--muted); margin-bottom:.8rem}
    .chart-card canvas{width:100%!important; height:170px!important}

    /* ===== Tarjetas de evento ===== */
    .event-card{background:#fff;border:1px solid var(--card-bd);border-radius:1rem;overflow:hidden;display:flex;flex-direction:column;box-shadow:0 8px 28px rgba(2,6,23,.06)}
    .event-cover{width:100%;height:140px;background:#f3f4f6;object-fit:cover}
    .event-body{padding:0.9rem}
    .event-title{font-weight:800;color:#111827;font-size:1rem;line-height:1.25}
    .event-meta{font-size:.8rem;color:#6b7280}
    .badge{display:inline-flex;align-items:center;gap:.35rem;padding:.25rem .6rem;border-radius:9999px;font-size:.7rem;font-weight:700}
    .b-pub{background:#dcfce7;color:#166534}
    .b-bor{background:#fef9c3;color:#854d0e}
    .b-can{background:#fee2e2;color:#991b1b}
    .btn{display:inline-flex;align-items:center;gap:.4rem;padding:.45rem .75rem;border-radius:.6rem;font-weight:600}
    .btn-primary{background:linear-gradient(90deg,var(--p-blue),var(--p-cyan));color:#fff}
    .btn-ghost{background:#f3f4f6;color:#111827}
  </style>
@endpush

@section('content')
  <div class="grid gap-6">

    {{-- ===== KPIs (con sparklines) ===== --}}
    <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
      <div class="kpi">
        <div>
          <div class="label">Eventos</div>
          <div class="flex items-center gap-2 mt-1">
            <div id="kpiTotal" class="value">—</div>
            <span id="kpiTotalDelta" class="delta up hidden"><i class="fa-solid fa-arrow-trend-up"></i><span></span></span>
          </div>
        </div>
        <canvas id="sparkTotal"></canvas>
      </div>
      <div class="kpi">
        <div>
          <div class="label">Publicados</div>
          <div class="flex items-center gap-2 mt-1">
            <div id="kpiPub" class="value">—</div>
            <span id="kpiPubDelta" class="delta up hidden"><i class="fa-solid fa-arrow-trend-up"></i><span></span></span>
          </div>
        </div>
        <canvas id="sparkPub"></canvas>
      </div>
      <div class="kpi">
        <div>
          <div class="label">Borradores</div>
          <div class="flex items-center gap-2 mt-1">
            <div id="kpiBor" class="value">—</div>
            <span id="kpiBorDelta" class="delta hidden"><i class="fa-solid fa-arrow-trend-down"></i><span></span></span>
          </div>
        </div>
        <canvas id="sparkBor"></canvas>
      </div>
      <div class="kpi">
        <div>
          <div class="label">Cancelados</div>
          <div class="flex items-center gap-2 mt-1">
            <div id="kpiCan" class="value">—</div>
            <span id="kpiCanDelta" class="delta hidden"><i class="fa-solid fa-arrow-trend-up"></i><span></span></span>
          </div>
        </div>
        <canvas id="sparkCan"></canvas>
      </div>
    </section>

    {{-- ===== Filtros ===== --}}
    <section class="p-4 rounded-2xl bg-white border">
      <div class="grid gap-4 md:grid-cols-3">
        <div>
          <label class="text-xs font-semibold text-gray-600">Estado</label>
          <select id="filtroEstado" class="w-full mt-1 rounded-lg border-gray-300">
            <option value="todos">Todos</option>
            <option value="publicado">Publicado</option>
            <option value="borrador">Borrador</option>
            <option value="cancelado">Cancelado</option>
          </select>
        </div>
        <div class="md:col-span-2">
          <label class="text-xs font-semibold text-gray-600">Buscar</label>
          <input id="filtroTexto" class="w-full mt-1 rounded-lg border-gray-300 px-3 py-2" placeholder="Título, ciudad, tipo…">
        </div>
      </div>
    </section>

    {{-- ===== Gráficas ===== --}}
    <section class="grid gap-4 xl:grid-cols-3">
      <div class="chart-card">
        <div class="chart-title">Eventos por mes</div>
        <div class="chart-sub">Últimos 12 meses</div>
        <canvas id="chEventosMes"></canvas>
      </div>
      <div class="chart-card">
        <div class="chart-title">Distribución por tipo</div>
        <div class="chart-sub">Top tipos de evento</div>
        <canvas id="chTipos"></canvas>
      </div>
      <div class="chart-card">
        <div class="chart-title">Estados</div>
        <div class="chart-sub">Publicado / Borrador / Cancelado</div>
        <canvas id="chEstados"></canvas>
      </div>

      <div class="chart-card">
        <div class="chart-title">Top ciudades</div>
        <div class="chart-sub">Ubicaciones más frecuentes</div>
        <canvas id="chCiudades"></canvas>
      </div>
      <div class="chart-card">
        <div class="chart-title">Capacidad total por mes</div>
        <div class="chart-sub">Suma de capacidad_max</div>
        <canvas id="chCapacidadMes"></canvas>
      </div>
      <div class="chart-card">
        <div class="chart-title">Ocupación por evento</div>
        <div class="chart-sub">voluntarios_count / capacidad_max (Top 10)</div>
        <canvas id="chOcupacion"></canvas>
      </div>
    </section>

    {{-- ===== Grid de tarjetas de eventos ===== --}}
    <section class="rounded-2xl bg-white border p-4">
      <div id="cardsContainer" class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
        <div class="col-span-full text-center text-gray-500 py-10" id="loader">Cargando…</div>
      </div>
    </section>

  </div>
@endsection

@push('body')
  <script type="module" src="{{ asset('scripts/dashboard-eventos.js') }}"></script>
@endpush
