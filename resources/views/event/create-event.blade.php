@extends('layouts.adminlte')

@section('title','UNI2 • Crear evento')
@section('page_title','Crear evento')
@section('page_subtitle','Comparte tu evento con la comunidad')

{{-- Acciones en NAVBAR (solo una vez) --}}
@section('header_actions')
  <li class="nav-item">
    <a href="{{ route('home.ong') }}" class="btn btn-outline-secondary btn-sm mr-2">
      <i class="fas fa-times mr-1"></i> Cancelar
    </a>
  </li>
  <li class="nav-item">
    <button type="submit" form="createEventJsonForm" class="btn btn-primary btn-sm">
      <i class="fas fa-paper-plane mr-1"></i> Publicar evento
    </button>
  </li>
@endsection

@push('head')
  <meta name="api-base" content="{{ config('app.url') ?? request()->getSchemeAndHttpHost() }}">
  <script src="{{ asset('assets/js/config.js') }}"></script>
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>

  <style>
    /* === Estilos compartidos para previews de imágenes (crear/editar) === */
    #previewContainer{
      display:flex; flex-wrap:wrap; gap:1rem; margin-top:1rem;
    }
    #previewContainer .image-preview-item{
      position:relative; width:120px; height:120px; /* tamaño UNIFICADO */
    }
    #previewContainer .image-preview-item img{
      width:100%; height:100%; object-fit:cover;
      border-radius:.5rem; border:2px solid #dee2e6;
    }
    #previewContainer .image-preview-item .btn-remove{
      position:absolute; top:-8px; right:-8px; width:28px; height:28px; padding:0;
      border-radius:50%; background:#dc3545; color:#fff; border:2px solid #fff;
      cursor:pointer; display:flex; align-items:center; justify-content:center;
      font-size:14px; transition:all .2s; box-shadow:0 2px 4px rgba(0,0,0,.2);
    }
    #previewContainer .image-preview-item .btn-remove:hover{
      background:#c82333; transform:scale(1.1);
    }

    /* Mapa */
    #map{ height:280px; }
  </style>
@endpush

@section('content')
  <form id="createEventJsonForm" enctype="multipart/form-data" autocomplete="off">
    {{-- Información básica --}}
    <div class="card card-primary card-outline">
      <div class="card-header">
        <h3 class="card-title">
          <i class="fa-solid fa-circle-info mr-2 text-primary"></i>Información básica
        </h3>
        <p class="card-subtitle text-muted small mb-0">Datos principales de tu evento</p>
      </div>

      <div class="card-body">
        <div class="form-group">
          <label for="titulo">Título del evento *</label>
          <input type="text" id="titulo" required class="form-control" placeholder="¿Cómo se llama tu evento?">
        </div>

        <div class="form-group">
          <label>Imágenes promocionales</label>
          <div class="custom-file">
            <input type="file" id="imagenesPromocionales" name="imagenesPromocionales[]" accept="image/*" multiple class="custom-file-input">
            <label class="custom-file-label" for="imagenesPromocionales">Selecciona o arrastra imágenes</label>
          </div>
          <div id="previewContainer"></div>
        </div>

        <div class="form-group">
          <label for="descripcion">Descripción</label>
          <textarea id="descripcion" rows="4" class="form-control" placeholder="Describe tu evento…"></textarea>
        </div>

        <div class="row">
          <div class="col-md-6">
            <div class="form-group">
              <label for="fechaInicio">Fecha y hora de inicio *</label>
              <input type="datetime-local" id="fechaInicio" required class="form-control">
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label for="fechaFinal">Fecha y hora de finalización</label>
              <input type="datetime-local" id="fechaFinal" class="form-control">
            </div>
          </div>
        </div>
      </div>
    </div>

    {{-- Ubicación --}}
    <div class="card card-success card-outline">
      <div class="card-header">
        <h3 class="card-title">
          <i class="fa-solid fa-location-dot mr-2 text-success"></i>Ubicación
        </h3>
        <p class="card-subtitle text-muted small mb-0">Haz clic en el mapa para marcar el lugar</p>
      </div>
      <div class="card-body">
        <div id="map" class="border rounded mb-3"></div>
        <input type="hidden" id="lat" name="lat">
        <input type="hidden" id="lng" name="lng">

        <div class="form-group">
          <label for="locacion">Dirección</label>
          <input type="text" id="locacion" required readonly class="form-control bg-light" placeholder="Se llenará al seleccionar en el mapa">
          <small id="ciudadInfo" class="form-text text-muted font-weight-bold"></small>
        </div>
      </div>
    </div>

    {{-- Detalles --}}
    <div class="card card-info card-outline">
      <div class="card-header">
        <h3 class="card-title"><i class="fa-solid fa-gear mr-2 text-info"></i>Detalles del evento</h3>
        <p class="card-subtitle text-muted small mb-0">Configuración y características</p>
      </div>
      <div class="card-body">
        <div class="row">
          <div class="col-md-6">
            <div class="form-group">
              <label for="tipoEvento">Tipo de evento *</label>
              <select id="tipoEvento" required class="form-control">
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
          </div>

          <div class="col-md-6">
            <div class="form-group">
              <label for="capacidadMaxima">Capacidad máxima</label>
              <input id="capacidadMaxima" type="number" min="1" class="form-control" placeholder="Ej: 120">
            </div>
          </div>

          <div class="col-md-6">
            <div class="form-group">
              <label for="estado">Estado</label>
              <select id="estado" class="form-control">
                <option value="borrador">Borrador</option>
                <option value="publicado">Publicado</option>
                <option value="cancelado">Cancelado</option>
              </select>
            </div>
          </div>

          <div class="col-md-6">
            <div class="form-group">
              <label for="fechaLimiteInscripcion">Límite de inscripción</label>
              <input id="fechaLimiteInscripcion" type="datetime-local" class="form-control">
            </div>
          </div>
        </div>

        <div class="form-check bg-light p-3 rounded">
          <input id="inscripcionAbierta" type="checkbox" class="form-check-input" checked>
          <label for="inscripcionAbierta" class="form-check-label">
            <strong>Inscripción abierta</strong>
            <small class="d-block text-muted">Los usuarios podrán inscribirse automáticamente</small>
          </label>
        </div>
      </div>
    </div>

    <div id="result" class="text-center text-sm font-weight-bold mb-3"></div>
  </form>
@endsection

@push('body')
  <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

  {{-- Barra de progreso (opcional, sin barra pegajosa) --}}
  <script>
    function updateProgress(){
      const form = document.getElementById('createEventJsonForm');
      const req  = form.querySelectorAll('input[required],select[required],textarea[required]');
      let filled=0; req.forEach(el=>{ if((el.value||'').trim()!=='') filled++; });
      const pct = Math.round((filled/req.length)*100) || 0;
      let bar = document.getElementById('progressBar');
      if (!bar) {
        const header = document.querySelector('.content-header .col-sm-6');
        const div = document.createElement('div');
        div.className='progress mt-2';
        div.innerHTML='<div id="progressBar" class="progress-bar bg-primary" style="width:0%"></div>';
        header && header.appendChild(div);
        bar = div.querySelector('#progressBar');
      }
      bar.style.width = pct+'%';
      bar.innerText = pct + '%';
    }
    document.getElementById('createEventJsonForm').addEventListener('input',updateProgress);
    document.getElementById('createEventJsonForm').addEventListener('change',updateProgress);
    updateProgress();
  </script>

  <script defer src="{{ asset('scripts/events/create-event.js') }}"></script>
@endpush
