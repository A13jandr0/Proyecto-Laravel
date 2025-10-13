// public/scripts/events/edit-event.js
(function () {
  'use strict';

  const token = localStorage.getItem('token');
  const tipoUsuario = (localStorage.getItem('tipo_usuario') || '').toUpperCase();

  // Solo ONG puede entrar
  if (!token || tipoUsuario !== 'ONG') {
    alert('Acceso permitido solo para ONG.');
    window.location.href = '/';
    return;
  }

  const params = new URLSearchParams(location.search);
  const eventoId = params.get('id');
  if (!eventoId) {
    alert('ID de evento no especificado');
    window.location.href = '/home-ong';
    return;
  }

  function base() {
    const meta = document.querySelector('meta[name="api-base"]');
    if (window.API_BASE_URL) return String(window.API_BASE_URL).replace(/\/+$/, '');
    if (meta && meta.content) return meta.content.replace(/\/+$/, '');
    return window.location.origin.replace(/\/+$/, '');
  }
  const API_BASE = base();
  const API = (p) => `${API_BASE}${p}`;

  // MAPA
  const map = L.map('map').setView([-16.5, -68.15], 12);
  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { attribution: '© OpenStreetMap' }).addTo(map);
  let marker, selectedLat = null, selectedLng = null;

  map.on('click', async (e) => {
    selectedLat = e.latlng.lat;
    selectedLng = e.latlng.lng;

    if (marker) marker.setLatLng(e.latlng);
    else marker = L.marker(e.latlng).addTo(map);

    document.getElementById('lat').value = selectedLat;
    document.getElementById('lng').value = selectedLng;

    try {
      const r = await fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${selectedLat}&lon=${selectedLng}&addressdetails=1`);
      const data = await r.json();
      const direccion = data.display_name || 'Ubicación seleccionada';
      document.getElementById('locacion').value = direccion;
      const ciudad = data.address?.city || data.address?.town || data.address?.state || '';
      document.getElementById('ciudadInfo').textContent = ciudad ? `📍 ${ciudad}` : '';
    } catch {
      document.getElementById('locacion').value = `Lat: ${selectedLat.toFixed(6)}, Lng: ${selectedLng.toFixed(6)}`;
    }
  });

  // CARGAR EVENTO
  async function cargarEvento() {
    const res = await fetch(API(`/api/eventos/${eventoId}`), {
      headers: { 'Authorization': `Bearer ${token}`, 'Accept': 'application/json' }
    });
    if (!res.ok) {
      const t = await res.text().catch(()=> '');
      throw new Error(`Error ${res.status}: ${t || res.statusText}`);
    }
    const json = await res.json();
    if (!json.success || !json.evento) throw new Error(json.error || 'Sin datos');
    return json.evento;
  }

  function dtLocal(s) {
    if (!s) return '';
    const d = new Date(s);
    if (isNaN(d)) return '';
    const y = d.getFullYear();
    const m = String(d.getMonth() + 1).padStart(2, '0');
    const da = String(d.getDate()).padStart(2, '0');
    const h = String(d.getHours()).padStart(2, '0');
    const mi = String(d.getMinutes()).padStart(2, '0');
    return `${y}-${m}-${da}T${h}:${mi}`;
  }

  function renderImagenesExistentes(imgs = []) {
    const box = document.getElementById('previewContainer');
    box.innerHTML = '<p class="text-sm text-gray-600 w-full">Imágenes actuales:</p>';
    imgs.forEach(u => {
      const div = document.createElement('div');
      div.className = 'relative';
      div.innerHTML = `<img src="${u}" class="w-24 h-24 object-cover rounded-lg border-2 border-gray-300" alt="Imagen">`;
      box.appendChild(div);
    });
  }

  let selectedFiles = [];
  const imageInput = document.getElementById('imagenesPromocionales');
  const previewContainer = document.getElementById('previewContainer');
  const eliminarImagenes = document.getElementById('eliminarImagenes');

  imageInput.addEventListener('change', (e) => {
    const files = Array.from(e.target.files);
    selectedFiles = files;
    previewContainer.innerHTML = '';
    files.forEach((file, idx) => {
      const reader = new FileReader();
      reader.onload = (ev) => {
        const el = document.createElement('div');
        el.className = 'relative group';
        el.innerHTML = `
          <img src="${ev.target.result}" class="w-24 h-24 object-cover rounded-lg border-2 border-gray-300" alt="Preview">
          <button type="button" class="absolute -top-2 -right-2 w-6 h-6 bg-red-500 text-white rounded-full opacity-0 group-hover:opacity-100 transition-opacity" data-i="${idx}">
            <i class="fa-solid fa-xmark text-xs"></i>
          </button>`;
        previewContainer.appendChild(el);
        el.querySelector('button').onclick = () => {
          selectedFiles.splice(idx, 1);
          el.remove();
          const dt = new DataTransfer();
          selectedFiles.forEach(f => dt.items.add(f));
          imageInput.files = dt.files;
        };
      };
      reader.readAsDataURL(file);
    });
  });

  // SUBMIT
  const form = document.getElementById('editEventForm');
  const resultDiv = document.getElementById('result');

  function showMessage(msg, type='info') {
    resultDiv.textContent = msg;
    resultDiv.className = 'text-center text-sm font-medium p-4 rounded-lg mt-4 ';
    resultDiv.className += type==='error'   ? 'bg-red-100 text-red-700 border border-red-200'
                    : type==='success' ? 'bg-green-100 text-green-700 border border-green-200'
                    : type==='loading' ? 'bg-blue-100 text-blue-700 border border-blue-200'
                                       : 'bg-gray-100 text-gray-700 border border-gray-200';
    if (type!=='loading') setTimeout(()=>{resultDiv.textContent=''; resultDiv.className='';}, 5000);
  }

  form.addEventListener('submit', async (e) => {
    e.preventDefault();

    showMessage('Actualizando evento...', 'loading');

    const fd = new FormData();
    fd.append('_method', 'PUT');

    // Campos obligatorios / siempre enviados:
    fd.append('titulo', document.getElementById('titulo').value.trim());
    fd.append('tipo_evento', document.getElementById('tipoEvento').value);
    fd.append('inscripcion_abierta', document.getElementById('inscripcionAbierta').checked ? '1' : '0');
    fd.append('estado', document.getElementById('estado').value);

    // Solo si tienen valor (evita '' que rompe validaciones)
    const desc = document.getElementById('descripcion').value.trim();
    if (desc) fd.append('descripcion', desc);

    const fIni = document.getElementById('fechaInicio').value;
    if (fIni) fd.append('fecha_inicio', fIni);        // requerido por tu form

    const fFin = document.getElementById('fechaFinal').value;
    if (fFin) fd.append('fecha_final', fFin);

    const fLim = document.getElementById('fechaLimiteInscripcion').value;
    if (fLim) fd.append('limite_inscripcion', fLim);

    const cap = document.getElementById('capacidadMaxima').value;
    if (cap) fd.append('capacidad_max', cap);

    const latActual = document.getElementById('lat').value;
    const lngActual = document.getElementById('lng').value;
    const loc = document.getElementById('locacion').value.trim();

    if (selectedLat != null) fd.append('lat', selectedLat);
    else if (latActual) fd.append('lat', latActual);

    if (selectedLng != null) fd.append('lng', selectedLng);
    else if (lngActual) fd.append('lng', lngActual);

    if (loc) fd.append('locacion', loc);

    // Imágenes
    if (eliminarImagenes?.checked) fd.append('eliminar_imagenes', '1');
    if (selectedFiles.length > 0) selectedFiles.forEach(f => fd.append('imagenesPromocionales[]', f));

    try {
      const res = await fetch(API(`/api/eventos/${eventoId}`), {
        method: 'POST', // _method=PUT
        headers: { 'Authorization': `Bearer ${token}`, 'Accept': 'application/json' },
        body: fd
      });

      const ct = res.headers.get('content-type') || '';
      const data = ct.includes('application/json') ? await res.json() : { success: res.ok };

      if (!res.ok || !data.success) throw new Error(data.error || 'Error al actualizar');

      showMessage('¡Evento actualizado exitosamente! ✓', 'success');
      setTimeout(()=> location.href = '/home-ong', 1200);

    } catch (err) {
      console.error(err);
      showMessage('Error: ' + err.message, 'error');
    }
  });

  // INIT
  (async () => {
    try {
      const evt = await cargarEvento();

      // Prefill
      document.getElementById('titulo').value = evt.titulo || '';
      document.getElementById('descripcion').value = evt.descripcion || '';
      document.getElementById('tipoEvento').value = evt.tipo_evento || '';
      document.getElementById('capacidadMaxima').value = evt.capacidad_max || '';
      document.getElementById('estado').value = evt.estado || 'borrador';
      document.getElementById('inscripcionAbierta').checked = !!evt.inscripcion_abierta;

      if (evt.fecha_inicio) document.getElementById('fechaInicio').value = dtLocal(evt.fecha_inicio);
      if (evt.fecha_final)  document.getElementById('fechaFinal').value  = dtLocal(evt.fecha_final);
      if (evt.limite_inscripcion) document.getElementById('fechaLimiteInscripcion').value = dtLocal(evt.limite_inscripcion);

      // Ubicación existente (no obliga clic)
      if (evt.lat && evt.lng) {
        const lat = parseFloat(evt.lat);
        const lng = parseFloat(evt.lng);
        document.getElementById('lat').value = lat;
        document.getElementById('lng').value = lng;
        document.getElementById('locacion').value = evt.locacion || '';
        map.setView([lat, lng], 14);
        marker = L.marker([lat, lng]).addTo(map);
      }

      if (Array.isArray(evt.imagenes)) renderImagenesExistentes(evt.imagenes);

      showMessage('Evento cargado correctamente', 'success');
    } catch (e) {
      console.error(e);
      showMessage('Error al cargar evento: ' + e.message, 'error');
    }
  })();

})();
