{{-- resources/views/event/create-mega-event.blade.php --}}
@extends('layouts.dashboard')

@section('title','UNI2 • Crear Mega Evento (Demo sin API)')
@section('page_title','Crear Mega Evento')
@section('page_subtitle','Esta pantalla no guarda en servidor: solo muestra el resultado en pantalla')

@push('head')
  {{-- Iconos --}}
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" referrerpolicy="no-referrer"/>

  {{-- Teléfono con banderas (intl-tel-input) --}}
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/intl-tel-input@18.2.1/build/css/intlTelInput.css">

  <style>
    :root{
      --primary-blue:#145873;--secondary-teal:#24A6A6;--primary-green:#74A629;--light-green:#88BF36;
      --dark:#0D0D0D;--white:#ffffff;--light-gray:#f8f9fa;--border-gray:#e4e6ea;--text-gray:#65676b;--hover-gray:#f2f3f5;
    }
    .container-mega{max-width:960px;margin:0 auto;padding:20px}
    .header-mega{background:linear-gradient(135deg,var(--primary-blue),var(--secondary-teal));color:#fff;border-radius:16px}
    .back-btn{background:rgba(255,255,255,.18);border:2px solid rgba(255,255,255,.3)}
    .form-container{background:#fff;border:1px solid #eef0f3;border-radius:16px}
    label.b{display:block;font-weight:600;margin-bottom:6px}
    .i{width:100%;padding:12px 14px;border:2px solid #e3e6ec;border-radius:10px;outline:0;font-size:14px}
    .i:focus{border-color:#22a3a3;background:#f7fbfb}
    .grid{display:grid;gap:14px}
    @media(min-width:640px){.g2{grid-template-columns:1fr 1fr}}
    .fieldset{
      border:2px solid var(--border-gray);
      border-radius:12px;
      background:linear-gradient(135deg,var(--light-gray), rgba(116,166,41,.06));
      padding:20px;
      margin-top:16px
    }
    .legend{font-weight:800;color:#0c5460;margin-bottom:14px;font-size:1.1rem}
    .dynamic-item{
      display:flex;gap:10px;align-items:center;margin-bottom:12px;padding:10px;background:#fff;border:1px solid var(--border-gray);border-radius:8px
    }
    .dynamic-item input{flex:1;margin:0;min-width:0}
    .btn-add{
      background:linear-gradient(135deg,var(--primary-green),var(--light-green));
      color:#fff;border:none;padding:10px 18px;border-radius:10px;cursor:pointer;font-weight:700;font-size:.95rem;transition:all .2s;display:inline-flex;align-items:center;gap:6px
    }
    .btn-add:hover{transform:translateY(-2px);box-shadow:0 4px 12px rgba(116,166,41,.3)}
    .btn-add:active{transform:translateY(0)}
    .btn-del{background:#ff6b6b;color:#fff;border:none;padding:8px 12px;border-radius:8px;cursor:pointer;font-size:.9rem;flex-shrink:0;transition:background .2s}
    .btn-del:hover{background:#ff5252}
    .file-upload{position:relative;border:2px dashed var(--border-gray);border-radius:10px;background:var(--light-gray);padding:18px;text-align:center}
    .file-upload input[type="file"]{position:absolute;inset:0;opacity:0;cursor:pointer}
    .image-preview-container{margin-top:12px;display:grid;grid-template-columns:repeat(auto-fill,minmax(150px,1fr));gap:12px}
    .image-preview{position:relative;border-radius:8px;overflow:hidden;border:2px solid var(--border-gray)}
    .image-preview img{width:100%;height:120px;object-fit:cover}
    .image-preview button{position:absolute;top:8px;right:8px;border:0;background:#ff6b6b;color:#fff;border-radius:50%;width:26px;height:26px;cursor:pointer}
    .progress-bar{position:fixed;top:0;left:0;width:0;height:3px;background:linear-gradient(90deg,var(--primary-green),var(--light-green));z-index:1000;transition:width .3s}
    pre.output{background:#0b1020;color:#e9f0ff;border-radius:12px;padding:14px;overflow:auto;max-height:360px}

    /* Estilos para intl-tel-input */
    .iti{display:block;width:100%!important}
    .iti__flag-container{position:absolute;top:0;bottom:0;left:0}
    .iti__selected-flag{padding:0 0 0 8px;display:flex;align-items:center}
    .iti input[type="tel"]{padding-left:52px!important;width:100%!important}

    /* Toast */
    .toast-notification{
      position:fixed;top:20px;right:20px;background:linear-gradient(135deg,var(--primary-green),var(--light-green));
      color:#fff;padding:20px 24px;border-radius:12px;box-shadow:0 8px 24px rgba(0,0,0,.2);z-index:9999;display:flex;align-items:center;gap:12px;animation:slideIn .4s ease-out;min-width:320px;max-width:420px
    }
    .toast-icon{font-size:28px;animation:scaleIn .5s ease-out .2s both}
    .toast-content h4{font-weight:700;font-size:1.1rem;margin:0 0 4px}
    .toast-content p{margin:0;opacity:.95;font-size:.9rem}
    .toast-close{background:rgba(255,255,255,.2);border:0;color:#fff;width:28px;height:28px;border-radius:50%;cursor:pointer;margin-left:auto;flex-shrink:0;font-size:18px;display:flex;align-items:center;justify-content:center}
    .toast-close:hover{background:rgba(255,255,255,.3)}
    @keyframes slideIn{from{transform:translateX(400px);opacity:0}to{transform:translateX(0);opacity:1}}
    @keyframes slideOut{from{transform:translateX(0);opacity:1}to{transform:translateX(400px);opacity:0}}
    @keyframes scaleIn{from{transform:scale(0)}to{transform:scale(1)}}
    .toast-notification.removing{animation:slideOut .3s ease-in forwards}
    .space-y-6 > * + * {margin-top:1.5rem}
    .space-y-5 > * + * {margin-top:1.25rem}
  </style>
@endpush

@section('content')
  <div id="progressBar" class="progress-bar"></div>

  <div class="container-mega space-y-6">
    {{-- HEADER --}}
    <section class="header-mega p-6">
      <div style="display:flex;align-items:center;justify-content:space-between;gap:12px">
        <a href="{{ url()->previous() }}" class="back-btn text-white px-4 py-2 rounded-lg hover:bg-white/30" style="text-decoration:none;display:inline-flex;align-items:center;border-radius:8px">
          <i class="fas fa-chevron-left mr-2"></i> Volver
        </a>
        <div style="text-align:right">
          <h1 style="font-weight:700;font-size:1.25rem;margin:0"><i class="fas fa-calendar-plus mr-2"></i>Crear Mega Evento</h1>
          <p style="opacity:.9;margin:4px 0 0 0;font-size:.9rem">Demo local (sin requests)</p>
        </div>
      </div>
    </section>

    {{-- FORM --}}
    <section class="form-container p-6">
      <form id="createMegaForm" class="space-y-5" autocomplete="off">
        {{-- Título --}}
        <div>
          <label class="b"><i class="fas fa-heading mr-1 text-cyan-700"></i> Título del Evento</label>
          <input type="text" name="titulo" class="i" placeholder="Ingresa un título impactante..." required>
        </div>

        {{-- Descripción --}}
        <div>
          <label class="b"><i class="fas fa-align-left mr-1 text-cyan-700"></i> Descripción</label>
          <textarea name="descripcion" class="i" rows="4" placeholder="Describe tu evento..."></textarea>
        </div>

        {{-- Fechas --}}
        <div class="grid g2">
          <div>
            <label class="b"><i class="fas fa-calendar-check mr-1 text-cyan-700"></i> Fecha de Inicio</label>
            <input type="datetime-local" name="fechaInicio" class="i" required>
          </div>
          <div>
            <label class="b"><i class="fas fa-calendar-times mr-1 text-cyan-700"></i> Fecha de Fin</label>
            <input type="datetime-local" name="fechaFin" class="i" required>
          </div>
        </div>

        {{-- Límite de inscripción --}}
        <div>
          <label class="b"><i class="fas fa-clock mr-1 text-cyan-700"></i> Fecha límite de inscripción</label>
          <input type="date" name="fechaLimiteInscripcion" class="i">
        </div>

        {{-- Ubicación --}}
        <div>
          <label class="b"><i class="fas fa-map-marker-alt mr-1 text-cyan-700"></i> Ubicación</label>
          <input type="text" name="ubicacion" class="i" placeholder="¿Dónde se realizará?" required>
        </div>

        {{-- Categoría / Capacidad --}}
        <div class="grid g2">
          <div>
            <label class="b"><i class="fas fa-tags mr-1 text-cyan-700"></i> Categoría</label>
            <select name="categoria" id="categoriaSelect" class="i" required>
              <option value="">Selecciona una categoría</option>
            </select>
          </div>
          <div>
            <label class="b"><i class="fas fa-users mr-1 text-cyan-700"></i> Capacidad Máxima</label>
            <input type="number" name="capacidadMaxima" class="i" placeholder="Número de participantes">
          </div>
        </div>

        {{-- Patrocinadores / Auspiciadores (solo UI demo) --}}
        <div class="grid g2">
          <div>
            <label class="b"><i class="fas fa-handshake mr-1 text-cyan-700"></i> Patrocinadores</label>
            <select id="patrocinadoresSelect" class="i" multiple size="5"></select>
          </div>
          <div>
            <label class="b"><i class="fas fa-medal mr-1 text-cyan-700"></i> Auspiciadores</label>
            <select id="auspiciadoresSelect" class="i" multiple size="5"></select>
          </div>
        </div>

        {{-- Switches --}}
        <div class="grid g2">
          <label style="display:flex;align-items:center;gap:10px;border:2px solid #e5e7eb;border-radius:8px;padding:10px 14px;background:#f9fafb;cursor:pointer">
            <input type="checkbox" name="requiereAprobacion" style="width:20px;height:20px;cursor:pointer;accent-color:#0891b2">
            <span style="font-weight:600"><i class="fas fa-check-circle mr-1 text-cyan-700"></i> Requiere Aprobación</span>
          </label>
          <label style="display:flex;align-items:center;gap:10px;border:2px solid #e5e7eb;border-radius:8px;padding:10px 14px;background:#f9fafb;cursor:pointer">
            <input type="checkbox" name="certificacionDisponible" style="width:20px;height:20px;cursor:pointer;accent-color:#0891b2">
            <span style="font-weight:600"><i class="fas fa-certificate mr-1 text-cyan-700"></i> Certificación Disponible</span>
          </label>
        </div>

        <label style="display:flex;align-items:center;gap:10px;border:2px solid #e5e7eb;border-radius:8px;padding:10px 14px;background:#f9fafb;max-width:400px;cursor:pointer">
          <input type="checkbox" name="esPublico" style="width:20px;height:20px;cursor:pointer;accent-color:#0891b2" checked>
          <span style="font-weight:600"><i class="fas fa-globe mr-1 text-cyan-700"></i> ¿Es público?</span>
        </label>

        {{-- Tags --}}
        <div>
          <label class="b"><i class="fas fa-hashtag mr-1 text-cyan-700"></i> Tags (selecciona al menos uno)</label>
          <select id="tagsSelect" class="i" multiple size="7" required></select>
        </div>

        {{-- Objetivos --}}
        <fieldset class="fieldset">
          <div class="legend"><i class="fas fa-bullseye mr-2 text-green-600"></i> Objetivos del Evento</div>
          <div id="objetivosContainer"></div>
          <button type="button" id="addObjetivoBtn" class="btn-add" style="margin-top:12px">
            <i class="fas fa-plus"></i> Añadir objetivo
          </button>
        </fieldset>

        {{-- Resultados --}}
        <fieldset class="fieldset">
          <div class="legend"><i class="fas fa-chart-line mr-2 text-green-600"></i> Resultados Esperados</div>
          <div id="resultadosContainer"></div>
          <button type="button" id="addResultadoBtn" class="btn-add" style="margin-top:12px">
            <i class="fas fa-plus"></i> Añadir resultado
          </button>
        </fieldset>

        {{-- Contacto (con banderas) --}}
        <fieldset class="fieldset">
          <div class="legend"><i class="fas fa-address-book mr-2 text-green-600"></i> Información de Contacto</div>
          <div class="grid g2" style="margin-top:12px">
            <div>
              <label class="b"><i class="fas fa-envelope mr-1 text-cyan-700"></i> Email</label>
              <input type="email" id="contactoEmail" class="i" placeholder="contacto@evento.com">
            </div>
            <div>
              <label class="b"><i class="fas fa-phone mr-1 text-cyan-700"></i> Teléfono</label>
              {{-- Restringido a numérico/telefónico --}}
              <input
                type="tel"
                id="contactoTelefono"
                class="i"
                inputmode="numeric"
                autocomplete="tel"
                pattern="[0-9()+\- ]*"
                placeholder="">
              <small style="color:#6b7280;font-size:.875rem;margin-top:4px;display:block">Selecciona el país con la bandera</small>
            </div>
          </div>
          <div style="margin-top:12px">
            <label class="b"><i class="fas fa-user mr-1 text-cyan-700"></i> Nombre de Contacto</label>
            <input type="text" id="contactoNombre" class="i" placeholder="Persona responsable">
          </div>
        </fieldset>

        {{-- Imágenes --}}
        <div>
          <label class="b"><i class="fas fa-images mr-1 text-cyan-700"></i> Imágenes Promocionales</label>
          <div class="file-upload">
            <input type="file" id="imagenesInput" multiple accept="image/*">
            <div><i class="fas fa-cloud-upload-alt mr-1"></i>Arrastra aquí o haz clic para seleccionar</div>
          </div>
          <div id="imagePreviewContainer" class="image-preview-container"></div>
        </div>

        {{-- Estado --}}
        <div>
          <label class="b"><i class="fas fa-info-circle mr-1 text-cyan-700"></i> Estado del Evento</label>
          <select name="estado" id="estadoSelect" class="i" required>
            <option value="">Selecciona el estado</option>
          </select>
        </div>

        <button type="submit" style="width:100%;padding:14px;border-radius:10px;color:#fff;font-weight:700;background:linear-gradient(135deg,#0e7490,#0891b2);border:none;cursor:pointer;font-size:1rem;transition:all .2s">
          <i class="fas fa-rocket mr-2"></i>Crear Mega Evento (solo demo)
        </button>
      </form>

      <pre id="output" class="output mt-4 hidden"></pre>
    </section>
  </div>
@endsection

@push('body')
  {{-- intl-tel-input --}}
  <script src="https://cdn.jsdelivr.net/npm/intl-tel-input@18.2.1/build/js/intlTelInput.min.js"></script>

  <script>
  (function(){
    'use strict';

    // --------- Datos locales (sin API) ----------
    const CATEGORIES = ['social','ambiental','educativo','salud','cultural','deportivo','tecnologico','otro'];
    const ESTADOS    = ['borrador','publicado','cancelado'];
    const TAGS       = [
      'reciclaje','voluntariado','reforestacion','salud','educacion',
      'inclusion','donaciones','proteccion_animal','limpieza','donacion_sangre',
      'tecnologia','cultura','deporte','agro','mujeres','ninez'
    ];
    const EMPRESAS   = [
      {id: 101, nombre:'Empresa Alpha'},
      {id: 102, nombre:'Comercial Beta'},
      {id: 103, nombre:'Fundación Gamma'},
      {id: 104, nombre:'Banco Delta'}
    ];

    // --------- Referencias ----------
    const form = document.getElementById('createMegaForm');
    const categoriaSelect = document.getElementById('categoriaSelect');
    const estadoSelect    = document.getElementById('estadoSelect');
    const tagsSelect      = document.getElementById('tagsSelect');
    const patrocinadoresSelect = document.getElementById('patrocinadoresSelect');
    const auspiciadoresSelect  = document.getElementById('auspiciadoresSelect');
    const output = document.getElementById('output');
    const progressBar = document.getElementById('progressBar');
    const objetivosContainer  = document.getElementById('objetivosContainer');
    const resultadosContainer = document.getElementById('resultadosContainer');

    // --------- Poblado de selects ----------
    CATEGORIES.forEach(c => {
      const o=document.createElement('option');
      o.value=c; o.textContent=c.charAt(0).toUpperCase()+c.slice(1);
      categoriaSelect.appendChild(o);
    });
    ESTADOS.forEach(s => {
      const o=document.createElement('option');
      o.value=s; o.textContent=s.charAt(0).toUpperCase()+s.slice(1);
      estadoSelect.appendChild(o);
    });
    TAGS.forEach(t => {
      const o=document.createElement('option');
      o.value=t;
      o.textContent=t.replaceAll('_',' ').split(' ').map(w=>w.charAt(0).toUpperCase()+w.slice(1)).join(' ');
      tagsSelect.appendChild(o);
    });
    EMPRESAS.forEach(e => {
      const o1=document.createElement('option'); o1.value=e.id; o1.textContent=e.nombre; patrocinadoresSelect.appendChild(o1);
      const o2=document.createElement('option'); o2.value=e.id; o2.textContent=e.nombre; auspiciadoresSelect.appendChild(o2);
    });

    // --------- Teléfono con banderas (solo números / sin letras) ----------
    const telInput = document.getElementById('contactoTelefono');
    let iti = null;

    setTimeout(function(){
      if(window.intlTelInput && telInput){
        iti = window.intlTelInput(telInput, {
          initialCountry: 'bo',
          preferredCountries: ['bo','py','pe','ar','br','cl','co','ec','mx','us','es'],
          separateDialCode: false,
          autoPlaceholder: 'polite',
          nationalMode: true,
          formatOnDisplay: true,
          utilsScript: 'https://cdn.jsdelivr.net/npm/intl-tel-input@18.2.1/build/js/utils.js'
        });
      }
    }, 50);

    const allowedRegex = /^[0-9()+\- ]$/;
    telInput.addEventListener('keypress', (e) => {
      const k = e.key;
      if (k === 'Backspace' || k === 'Delete' || k === 'Tab' || k === 'Enter' || k === 'Escape' || k.startsWith('Arrow')) return;
      if (!allowedRegex.test(k)) e.preventDefault();
    });
    telInput.addEventListener('input', () => {
      const cleaned = telInput.value.replace(/[^0-9()+\- ]+/g, '');
      if (cleaned !== telInput.value) telInput.value = cleaned;
    });
    telInput.addEventListener('paste', (e) => {
      const text = (e.clipboardData || window.clipboardData).getData('text');
      if (/[^0-9()+\- ]/.test(text)) {
        e.preventDefault();
        const filtered = text.replace(/[^0-9()+\- ]+/g, '');
        document.execCommand('insertText', false, filtered);
      }
    });
    telInput.addEventListener('drop', (e) => {
      const text = e.dataTransfer.getData('text');
      if (/[^0-9()+\- ]/.test(text)) {
        e.preventDefault();
        const filtered = text.replace(/[^0-9()+\- ]+/g, '');
        const start = telInput.selectionStart;
        const end = telInput.selectionEnd;
        const v = telInput.value;
        telInput.value = v.slice(0, start) + filtered + v.slice(end);
      }
    });

    // --------- Objetivos / Resultados ----------
    let objetivoCounter = 0;
    let resultadoCounter = 0;

    function addDyn(container, name, ph, counter){
      const uniqueId = counter++;
      const row = document.createElement('div');
      row.className = 'dynamic-item';
      row.setAttribute('data-id', uniqueId);

      const input = document.createElement('input');
      input.className = 'i';
      input.type = 'text';
      input.name = name;
      input.placeholder = ph;
      input.required = true;
      input.minLength = 3;

      const btnDel = document.createElement('button');
      btnDel.type = 'button';
      btnDel.className = 'btn-del';
      btnDel.innerHTML = '<i class="fas fa-times"></i>';
      btnDel.title = 'Eliminar';

      row.appendChild(input);
      row.appendChild(btnDel);
      container.appendChild(row);

      btnDel.addEventListener('click', function(evt){
        evt.preventDefault(); evt.stopPropagation();
        row.remove();
        updateProgress();
      });

      updateProgress();
      return counter;
    }

    document.getElementById('addObjetivoBtn').addEventListener('click', function(evt){
      evt.preventDefault(); evt.stopPropagation();
      objetivoCounter = addDyn(objetivosContainer, 'objetivos[]', 'Ej: Aumentar la conciencia ambiental en 30%', objetivoCounter);
    });

    document.getElementById('addResultadoBtn').addEventListener('click', function(evt){
      evt.preventDefault(); evt.stopPropagation();
      resultadoCounter = addDyn(resultadosContainer, 'resultadosEsperados[]', 'Ej: 100 participantes capacitados', resultadoCounter);
    });

    // Iniciar con uno de cada uno
    objetivoCounter = addDyn(objetivosContainer, 'objetivos[]', 'Ej: Aumentar la conciencia ambiental', objetivoCounter);
    resultadoCounter = addDyn(resultadosContainer, 'resultadosEsperados[]', 'Ej: 100 participantes capacitados', resultadoCounter);

    // --------- Imágenes (preview + drag & drop) ----------
    const fileInput = document.getElementById('imagenesInput');
    const imagePreviewContainer = document.getElementById('imagePreviewContainer');
    let selectedFiles = [];

    fileInput.addEventListener('change', function(){
      const files = Array.from(fileInput.files);
      selectedFiles = selectedFiles.concat(files);
      renderPreviews();
    });

    const uploadBox = fileInput.closest('.file-upload');
    ['dragenter','dragover','dragleave','drop'].forEach(function(eventName){
      uploadBox.addEventListener(eventName, function(e){
        e.preventDefault(); e.stopPropagation();
      });
    });
    uploadBox.addEventListener('drop', function(e){
      const files = Array.from(e.dataTransfer.files).filter(f => f.type.startsWith('image/'));
      if(files.length > 0){ selectedFiles = selectedFiles.concat(files); renderPreviews(); }
    });

    function renderPreviews(){
      imagePreviewContainer.innerHTML = '';
      selectedFiles.forEach(function(file, idx){
        const reader = new FileReader();
        reader.onload = function(e){
          const div = document.createElement('div');
          div.className = 'image-preview';

          const img = document.createElement('img');
          img.src = e.target.result;
          img.alt = file.name;

          const btn = document.createElement('button');
          btn.type = 'button';
          btn.innerHTML = '✖';
          btn.title = 'Quitar';
          btn.onclick = function(){
            selectedFiles.splice(idx, 1);
            renderPreviews();
          };

          div.appendChild(img);
          div.appendChild(btn);
          imagePreviewContainer.appendChild(div);
        };
        reader.readAsDataURL(file);
      });
    }

    // --------- Barra de progreso ----------
    function updateProgress(){
      const required = form.querySelectorAll('[required]');
      let filled = 0;

      required.forEach(function(el){
        if(el.tagName === 'SELECT'){
          if(el.multiple){ if(el.selectedOptions.length > 0) filled++; }
          else { if(el.value) filled++; }
        } else if(
          el.type === 'datetime-local' || el.type === 'date' || el.type === 'text' ||
          el.type === 'email' || el.type === 'number' || el.type === 'tel' ||
          el.tagName === 'TEXTAREA'
        ){
          if(el.value && el.value.trim() !== '') filled++;
        } else if(el.type === 'checkbox'){
          if(el.checked) filled++;
        }
      });

      const progress = required.length > 0 ? (filled / required.length) * 100 : 0;
      progressBar.style.width = progress + '%';
    }
    form.addEventListener('input', updateProgress);
    form.addEventListener('change', updateProgress);
    setTimeout(updateProgress, 200);

    // --------- Toast ----------
    function showNotification(title, message, duration){
      duration = duration || 5000;
      const toast = document.createElement('div');
      toast.className = 'toast-notification';
      toast.innerHTML = `
        <div class="toast-icon"><i class="fas fa-check-circle"></i></div>
        <div class="toast-content"><h4>${title}</h4><p>${message}</p></div>
        <button class="toast-close" title="Cerrar">&times;</button>
      `;
      document.body.appendChild(toast);
      toast.querySelector('.toast-close').addEventListener('click', () => {
        toast.classList.add('removing'); setTimeout(()=>toast.remove(),300);
      });
      setTimeout(()=>{ if(toast.parentElement){ toast.classList.add('removing'); setTimeout(()=>toast.remove(),300); } }, duration);
    }

    // --------- Submit (Demo) ----------
    form.addEventListener('submit', function(e){
      e.preventDefault();

      if(!categoriaSelect.value){ alert('Por favor, selecciona una categoría'); return; }
      if(!estadoSelect.value){ alert('Por favor, selecciona un estado'); return; }
      if(tagsSelect.selectedOptions.length === 0){ alert('Por favor, selecciona al menos un tag'); return; }

      // Datos de teléfono
      let telefonoData = {
        numeroCompleto: null,
        paisIso2: null,
        codigoPais: null,
        numeroNacional: telInput.value || null
      };
      if(iti){
        try{
          telefonoData.numeroCompleto = iti.getNumber();
          const countryData = iti.getSelectedCountryData();
          telefonoData.paisIso2 = countryData.iso2 || null;
          telefonoData.codigoPais = countryData.dialCode || null;
        }catch(err){ console.error('Error teléfono:', err); }
      }

      // Recolectar datos
      const data = {
        titulo: form.titulo.value.trim(),
        descripcion: form.descripcion.value.trim(),
        fechaInicio: form.fechaInicio.value ? new Date(form.fechaInicio.value).toISOString() : null,
        fechaFin: form.fechaFin.value ? new Date(form.fechaFin.value).toISOString() : null,
        fechaLimiteInscripcion: form.fechaLimiteInscripcion.value ? new Date(form.fechaLimiteInscripcion.value).toISOString() : null,
        ubicacion: form.ubicacion.value.trim(),
        categoria: categoriaSelect.value,
        capacidadMaxima: form.capacidadMaxima.value ? parseInt(form.capacidadMaxima.value, 10) : null,
        patrocinadores: Array.from(patrocinadoresSelect.selectedOptions).map(o=>Number(o.value)),
        auspiciadores: Array.from(auspiciadoresSelect.selectedOptions).map(o=>Number(o.value)),
        requiereAprobacion: form.requiereAprobacion.checked,
        certificacionDisponible: form.certificacionDisponible.checked,
        esPublico: form.esPublico.checked,
        tags: Array.from(tagsSelect.selectedOptions).map(o=>o.value),
        objetivos: Array.from(document.getElementsByName('objetivos[]')).map(i=>i.value.trim()).filter(Boolean),
        resultadosEsperados: Array.from(document.getElementsByName('resultadosEsperados[]')).map(i=>i.value.trim()).filter(Boolean),
        contactoInfo: {
          email: document.getElementById('contactoEmail').value.trim() || null,
          nombre: document.getElementById('contactoNombre').value.trim() || null,
          telefono: telefonoData.numeroCompleto,
          telefonoNacional: telefonoData.numeroNacional,
          paisIso2: telefonoData.paisIso2,
          codigoPais: telefonoData.codigoPais
        },
        imagenes: (function(){ return selectedFiles.map(f=>({name:f.name,size:f.size,type:f.type})) })(),
        estado: estadoSelect.value
      };

      // Mostrar output + toast (como antes)
      output.classList.remove('hidden');
      output.textContent = JSON.stringify({
        success: true,
        message: '¡Mega Evento creado exitosamente! (Modo Demo)',
        timestamp: new Date().toISOString(),
        payload: data
      }, null, 2);
      showNotification('🎉 ¡Mega Evento Creado!', 'El evento "'+data.titulo+'" ha sido creado exitosamente.', 3000);

      // === NUEVO: preparar “flash” para la Home y redirigir automáticamente ===
      // Generamos un objeto mínimo para pintar la tarjeta en Home.
      const flashMega = {
        id: Date.now(), // id temporal de demo
        titulo: data.titulo,
        descripcion: data.descripcion,
        estado: data.estado,
        fecha_inicio: data.fechaInicio,
        imagenes: [] // en demo no subimos a servidor, así que dejamos vacío
      };
      sessionStorage.setItem('UNI2_FLASH', JSON.stringify({
        type: 'success',
        entity: 'mega',
        mega: flashMega
      }));
      // Redirige a la Home ONG, con hash #mega para mayor claridad (opcional)
      setTimeout(() => {
        window.location.href = '/home-ong#mega';
      }, 800);
    });

  })();
  </script>
@endpush
