{{-- resources/views/event/detalle-evento.blade.php --}}
@extends('layouts.dashboard')

@section('title','UNI2 • Detalle de evento')
@section('page_title','Detalle del evento')
@section('page_subtitle','Revisa la información y gestiona tu evento')

{{-- Botón Volver + contenedor de acciones (Editar / Eliminar) --}}
@section('header_actions')
  <button id="volverBtn"
          class="rounded-xl bg-gradient-to-r from-cyan-600 to-cyan-700 hover:from-cyan-700 hover:to-cyan-800 text-white px-4 py-2.5 shadow-lg shadow-cyan-500/30 hover:shadow-xl hover:shadow-cyan-500/40 transition-all duration-300 font-medium">
    <i class="fa-solid fa-arrow-left mr-2"></i> Volver
  </button>
  <div id="actions" class="flex items-center gap-3"></div>
@endsection

@push('head')
  <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
  <style>
    .flyer-card{background:linear-gradient(180deg,#ffffff 0%,#f9fafb 100%);border:1px solid #e5e7eb}
    .hero{position:relative;overflow:hidden;border-radius:1.25rem;height:360px;background:linear-gradient(135deg,#f1f5f9 0%,#e2e8f0 100%)}
    .hero img{width:100%;height:100%;object-fit:cover}
    .hero .title-wrap{position:absolute;inset:0;display:flex;flex-direction:column;align-items:center;justify-content:center;text-align:center;padding:1rem;background:linear-gradient(180deg,rgba(0,0,0,.25) 0%,rgba(0,0,0,.25) 100%)}
    .hero h1{color:#fff;font-weight:800;letter-spacing:.02em;font-size:clamp(28px,4vw,44px)}
    .hero .tagline{color:#e0e7ff;font-weight:600;font-size:clamp(13px,2vw,16px)}
    .thumbs{display:grid;grid-template-columns:repeat(3,1fr);gap:.5rem}
    .thumb{border-radius:.75rem;overflow:hidden;border:2px solid #e5e7eb;height:128px;background:#f1f5f9;transition:transform .2s ease,border-color .2s ease}
    .thumb:hover{transform:translateY(-2px);border-color:#8b5cf6}
    .thumb img{width:100%;height:100%;object-fit:cover}
    .pill{display:inline-flex;align-items:center;gap:.5rem;padding:.4rem .75rem;border-radius:9999px;font-weight:700;font-size:.75rem}
    .pill-blue{background:#eef2ff;color:#3730a3}
    .pill-green{background:#dcfce7;color:#166534}
    .info-grid{display:grid;gap:.75rem}
    @media(min-width:768px){.info-grid{grid-template-columns:repeat(2,1fr)}}
    .info-item{display:flex;gap:.75rem;padding:.75rem;border-radius:.75rem;border:1px solid #e5e7eb;background:#fff}
    .info-ico{width:40px;height:40px;border-radius:.5rem;display:grid;place-items:center;color:#fff;background:linear-gradient(135deg,#6366f1 0%,#22d3ee 100%)}
    .info-lab{font-size:.70rem;letter-spacing:.06em;text-transform:uppercase;color:#94a3b8;font-weight:700}
    .info-val{font-size:.95rem;color:#111827;font-weight:600}

    /* Participantes */
    .part-card{border:1px solid #e5e7eb;background:#fff;border-radius:1rem}
    .badge{display:inline-flex;align-items:center;gap:.4rem;border-radius:9999px;font-weight:700;font-size:.75rem;padding:.25rem .6rem}
    .badge-green{background:#dcfce7;color:#166534}
    .badge-gray{background:#f3f4f6;color:#374151}
  </style>
@endpush

@section('content')
  {{-- El script usa este id para actualizar el título dinámico (lo dejamos oculto) --}}
  <h2 id="pageTitle" class="sr-only">Detalle del evento</h2>

  <div class="max-w-6xl mx-auto space-y-6">
    <section id="detalleContainer" class="flyer-card rounded-3xl p-5 md:p-8 shadow-xl">
      {{-- Loader inicial (remplazado por JS) --}}
      <div class="py-12 text-center">
        <div class="mx-auto w-10 h-10 rounded-full border-2 border-cyan-500 border-t-transparent animate-spin"></div>
        <p class="text-gray-500 mt-4 font-medium">Cargando detalle del evento…</p>
      </div>
    </section>

    {{-- PARTICIPANTES --}}
    <section id="participantesSection" class="part-card p-5 md:p-6 hidden">
      <div class="flex items-center justify-between gap-3 mb-4">
        <h3 class="text-lg font-bold text-gray-800 flex items-center gap-2">
          <i class="fa-solid fa-users"></i> Participantes
        </h3>
        <div class="flex items-center gap-2">
          <span id="yoParticipandoBadge" class="badge badge-green hidden">
            <i class="fa-solid fa-circle-check"></i>
            <span id="yoParticipandoText">Estás participando</span>
          </span>
          <span class="badge badge-gray">
            <i class="fa-solid fa-user-group"></i>
            <span>Total: <b id="totalParticipantes">0</b></span>
          </span>
        </div>
      </div>

      <div class="overflow-x-auto border rounded-xl">
        <table class="min-w-full text-sm">
          <thead class="bg-gray-50 text-gray-700">
            <tr>
              <th class="py-3 px-4 text-left font-semibold">#</th>
              <th class="py-3 px-4 text-left font-semibold">ID usuario</th>
              <th class="py-3 px-4 text-left font-semibold">Nombre</th>
            </tr>
          </thead>
          <tbody id="participantesBody" class="divide-y">
            <tr><td colspan="3" class="px-4 py-4 text-center text-gray-500">Cargando…</td></tr>
          </tbody>
        </table>
      </div>
    </section>
  </div>
@endsection

@push('body')
  <script type="module" src="{{ asset('scripts/events/detalle-evento.js') }}"></script>
@endpush
