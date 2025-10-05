/* ============ Config/estado ============ */
const API_BASE_URL = window.API_BASE || window.location.origin;
const token       = localStorage.getItem('token');
const tipoUsuario = localStorage.getItem('tipo_usuario');
const sqlUserId   = parseInt(localStorage.getItem('sqlUserId'), 10);
const allFiles    = [];
let ciudadDetectada = '';

/* ============ Utils UI ============ */
function msg(text, color = 'red') {
  const div = document.getElementById('result');
  div.className = `mt-2 text-${color}-600 font-medium`;
  div.textContent = text;
}
function clearMsg() { msg('', 'gray'); }

/* ============ Empresas ============ */
async function loadCompanies() {
  try {
    const res  = await fetch(`${API_BASE_URL}/api/events/empresas/disponibles`, {
      headers: { Authorization: `Bearer ${token}` }
    });
    const data = await res.json();
    if (!data.success) throw new Error(data.error || 'Error');

    const patrocinadoresBox = document.getElementById('patrocinadoresBox');
    const auspiciadoresBox  = document.getElementById('auspiciadoresBox');

    const makeCard = (emp, tipo) => {
      const wrap  = document.createElement('label');
      wrap.className = 'company-card';
      wrap.innerHTML = `
        <input type="checkbox" name="${tipo}" value="${emp.id}">
        <img src="${emp.avatar || '/assets/img/default-company.png'}" alt="${emp.nombre}" class="h-10 w-10 object-cover rounded-full">
        <span>${emp.nombre}</span>`;
      return wrap;
    };

    data.empresas.forEach(emp => {
      patrocinadoresBox.appendChild(makeCard(emp, 'patro'));
      auspiciadoresBox.appendChild(makeCard(emp, 'auspi'));
    });
  } catch (err) {
    console.error(err);
    msg('No se pudieron cargar las empresas.');
  }
}

/* ============ Invitados ============ */
async function loadInvitados() {
  try {
    const res  = await fetch(`${API_BASE_URL}/api/events/invitados`, {
      headers: { Authorization: `Bearer ${token}` }
    });
    const data = await res.json();
    if (!data.success) throw new Error(data.error || 'Error');

    const cont = document.getElementById('invitadosBox');
    cont.innerHTML = '';

    data.invitados.forEach(inv => {
      const wrap = document.createElement('label');
      wrap.className = 'company-card';
      wrap.innerHTML = `
        <input type="checkbox" name="invitados" value="${inv.invitadoID}">
        <img src="${inv.avatar || '/assets/img/default-user.png'}" alt="${inv.nombres} ${inv.apellidos}" class="h-10 w-10 object-cover rounded-full">
        <span>${inv.nombres} ${inv.apellidos}</span>`;
      cont.appendChild(wrap);
    });
  } catch (err) {
    console.error('Error cargando invitados:', err);
    msg('Error cargando invitados.');
  }
}

/* ============ Mapa Leaflet ============ */
let map, clickMarker;
function initMap() {
  const defaultLatLng = [-16.5, -68.13];
  map = L.map('map').setView(defaultLatLng, 13);
  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '© OpenStreetMap'
  }).addTo(map);

  map.on('click', async e => {
    const { lat, lng } = e.latlng;
    if (clickMarker) clickMarker.setLatLng(e.latlng);
    else {
      clickMarker = L.marker(e.latlng, { draggable: true }).addTo(map)
        .on('dragend', ev => updateCoords(ev.target.getLatLng()));
    }
    updateCoords({ lat, lng });
  });
}
function updateCoords({ lat, lng }) {
  document.getElementById('lat').value = lat;
  document.getElementById('lng').value = lng;
  fetchAddressAndFill(lat, lng);
}
async function fetchAddressAndFill(lat, lng) {
  try {
    const url = `https://nominatim.openstreetmap.org/reverse?lat=${lat}&lon=${lng}&format=json&addressdetails=1`;
    const r   = await fetch(url, { headers:{ Accept:'application/json' } });
    const j   = await r.json();
    document.getElementById('locacion').value = j.display_name || '';
    if (j.address) {
      ciudadDetectada = j.address.city || j.address.town || j.address.municipality ||
                        j.address.village || j.address.county || j.address.state || 'No especificada';
      const ciudadInfo = document.getElementById('ciudadInfo');
      if (ciudadInfo) ciudadInfo.textContent = `Ciudad: ${ciudadDetectada}`;
    }
  } catch (err) {
    console.error('Geocoding error:', err);
    ciudadDetectada = 'No especificada';
  }
}

/* ============ Previews imágenes ============ */
const inputImgs = document.getElementById('imagenesPromocionales');
const previewContainer = document.getElementById('previewContainer');

if (inputImgs) {
  inputImgs.addEventListener('change', () => {
    for (const file of inputImgs.files) {
      if (!allFiles.some(f => f.name === file.name && f.size === file.size)) {
        allFiles.push(file);
      }
    }
    renderPreviews();
  });
}
function renderPreviews() {
  previewContainer.innerHTML = '';
  allFiles.forEach((file, idx) => {
    const url = URL.createObjectURL(file);
    const wrapper = document.createElement('div');
    wrapper.className = 'relative w-24 h-24 border rounded overflow-hidden';
    wrapper.innerHTML = `
      <img src="${url}" alt="${file.name}" class="object-cover w-full h-full">
      <button data-idx="${idx}" class="absolute top-0 right-0 bg-black/50 text-white text-xs px-1">×</button>`;
    wrapper.querySelector('button').onclick = e => {
      const i = Number(e.currentTarget.dataset.idx);
      allFiles.splice(i, 1);
      renderPreviews();
    };
    previewContainer.appendChild(wrapper);
  });
}

/* ============ Progreso ============ */
function updateProgress() {
  const form = document.getElementById('createEventJsonForm');
  const inputs = form.querySelectorAll('input[required], select[required], textarea[required]');
  let filled = 0;
  inputs.forEach(i => { if (i.value.trim() !== '') filled++; });
  const pct = inputs.length ? Math.round((filled / inputs.length) * 100) : 0;
  document.getElementById('progressBar').style.width = pct + '%';
  document.getElementById('progressText').textContent = pct + '%';
}

/* ============ Validaciones de fecha (locales) ============ */
function parseLocalDateTime(dt) {
  if (!dt) return null;
  const [d, t] = dt.split('T');
  if (!d || !t) return null;
  const [y, m, day] = d.split('-').map(Number);
  const [hh, mm]   = t.split(':').map(Number);
  return new Date(y, (m - 1), day, hh, mm, 0, 0);
}

/* ============ Submit ============ */
document.getElementById('createEventJsonForm').addEventListener('submit', async e => {
  e.preventDefault();
  clearMsg();

  if (!token) return msg('Debes iniciar sesión.');
  if (tipoUsuario !== 'ONG' || isNaN(sqlUserId)) return msg('Solo una ONG autenticada puede crear un evento.');

  const titulo         = document.getElementById('titulo').value.trim();
  const descripcion    = document.getElementById('descripcion').value.trim();
  const fechaInicioRaw = document.getElementById('fechaInicio').value;
  const fechaFinalRaw  = document.getElementById('fechaFinal').value;
  const locacion       = document.getElementById('locacion').value.trim();
  const tipoEvento     = document.getElementById('tipoEvento').value.trim().toLowerCase();
  const capacidadRaw   = document.getElementById('capacidadMaxima').value;
  const inscAbierta    = document.getElementById('inscripcionAbierta').checked;
  const fechaLimRaw    = document.getElementById('fechaLimiteInscripcion').value;
  const estado         = document.getElementById('estado').value.trim();
  const lat            = parseFloat(document.getElementById('lat').value);
  const lng            = parseFloat(document.getElementById('lng').value);

  if (!titulo || !fechaInicioRaw || !locacion || !tipoEvento)
    return msg('Faltan campos obligatorios.');

  const ahora       = new Date();
  const fechaInicio = parseLocalDateTime(fechaInicioRaw);
  const fechaFinal  = parseLocalDateTime(fechaFinalRaw);
  const fechaLimite = parseLocalDateTime(fechaLimRaw);

  if (!fechaInicio || isNaN(fechaInicio.getTime())) {
    return msg('La Fecha de Inicio no es válida.');
  }
  if (fechaInicio.getTime() < ahora.getTime()) {
    return msg('La Fecha de Inicio no puede ser anterior al momento actual.');
  }
  if (fechaFinal && fechaFinal.getTime() < fechaInicio.getTime()) {
    return msg('La Fecha de Finalización debe ser igual o posterior a la de inicio.');
  }
  if (fechaLimite) {
    if (fechaLimite.getTime() < ahora.getTime()) {
      return msg('La Fecha Límite de Inscripción no puede ser anterior al momento actual.');
    }
    if (fechaLimite.getTime() > fechaInicio.getTime()) {
      return msg('La Fecha Límite de Inscripción debe ser igual o anterior a la Fecha de Inicio.');
    }
  }
  if (isNaN(lat) || isNaN(lng)) return msg('Selecciona la ubicación en el mapa.');

  const patroIds = [...document.querySelectorAll('input[name="patro"]:checked')].map(c => parseInt(c.value));
  const auspiIds = [...document.querySelectorAll('input[name="auspi"]:checked')].map(c => parseInt(c.value));
  const invitadoIds = [...document.querySelectorAll('input[name="invitados"]:checked')].map(el => parseInt(el.value, 10));

  const fd = new FormData();
  fd.append('titulo', titulo);
  fd.append('descripcion', descripcion);
  fd.append('fechaInicio', fechaInicio.toISOString());
  if (fechaFinal) fd.append('fechaFinal', fechaFinal.toISOString());
  if (fechaLimite) fd.append('fechaLimiteInscripcion', fechaLimite.toISOString());
  fd.append('tipoEvento', tipoEvento);
  fd.append('ongId', String(sqlUserId));
  if (capacidadRaw) fd.append('capacidadMaxima', String(parseInt(capacidadRaw,10)));
  fd.append('inscripcionAbierta', inscAbierta ? '1' : '0');
  fd.append('estado', estado);
  fd.append('lat', String(lat));
  fd.append('lng', String(lng));
  if (invitadoIds.length) fd.append('invitados', JSON.stringify(invitadoIds));
  if (patroIds.length) fd.append('patrocinadores', JSON.stringify(patroIds));
  if (auspiIds.length) fd.append('auspiciadores', JSON.stringify(auspiIds));
  const locacionObj = { direccion: locacion, ciudad: ciudadDetectada || 'No especificada', tipoLocacion: 'presencial' };
  fd.append('locacion', JSON.stringify(locacionObj));
  allFiles.forEach(f => fd.append('imagenesPromocionales[]', f));

  try {
    const r = await fetch(`${API_BASE_URL}/api/events`, {
      method:'POST',
      headers:{ Authorization:`Bearer ${token}` },
      body: fd
    });
    const j = await r.json();
    if (!r.ok || !j.success) {
      return msg(j.error || 'Error al crear evento.');
    }

    // Mostrar modal y link a detalle (ajusta URL según tu app)
    document.getElementById('viewEventBtn').href = `${API_BASE_URL}/eventos/${j.evento?.id || ''}`;
    document.getElementById('confirmModal').classList.remove('hidden');
    msg('');
  } catch (err) {
    console.error(err);
    msg('Error de red');
  }
});

/* ============ Init ============ */
document.addEventListener('DOMContentLoaded', () => {
  initMap();
  loadCompanies();
  loadInvitados();

  const form = document.getElementById('createEventJsonForm');
  form.addEventListener('input', updateProgress);
  form.addEventListener('change', updateProgress);
  updateProgress();
});
