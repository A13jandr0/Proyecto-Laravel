// public/scripts/events/detalle-evento.js

const token = localStorage.getItem('token');
const tipoUsuario = (localStorage.getItem('tipo_usuario') || '').toUpperCase();
const currentUserId = localStorage.getItem('id_usuario'); // para marcar "estás participando"

const params = new URLSearchParams(location.search);
const eventoId = params.get('id');

const API_BASE = (window.API_BASE_URL || window.location.origin).replace(/\/+$/, '');
const API = (p) => `${API_BASE}${p}`;

const headerActions = document.getElementById('actions');
const volverBtn = document.getElementById('volverBtn');
const pageTitle = document.getElementById('pageTitle');
const detalle = document.getElementById('detalleContainer');

const partSection = document.getElementById('participantesSection');
const partBody = document.getElementById('participantesBody');
const totalPartEl = document.getElementById('totalParticipantes');
const yoBadge = document.getElementById('yoParticipandoBadge');
const yoText  = document.getElementById('yoParticipandoText');

if (!eventoId) {
  detalle.innerHTML = '<p class="text-center text-red-500">ID no especificado.</p>';
  throw new Error('ID no especificado');
}

volverBtn.onclick = () => history.length > 1 ? history.back() : (location.href = '/home-ong');

// =======================
// Utils
// =======================
async function asJson(res) {
  const ct = res.headers.get('content-type') || '';
  if (ct.includes('application/json')) return res.json();
  const txt = await res.text();
  throw new Error(`Respuesta no JSON (${res.status}): ${txt.slice(0,120)}`);
}

// =======================
// API fetchers
// =======================
async function fetchDetalle() {
  const url = API(`/api/eventos/${eventoId}`);
  const res = await fetch(url, {
    headers: { 'Authorization': `Bearer ${token}`, 'Accept': 'application/json' }
  });
  const json = await asJson(res);
  if (!res.ok || !json.success || !json.evento) throw new Error(json.error || 'Sin datos');
  return json.evento;
}

async function fetchVoluntarios() {
  const url = API(`/api/eventos/${eventoId}/voluntarios`);
  const res = await fetch(url, { headers: { 'Authorization': `Bearer ${token}`, 'Accept': 'application/json' } });
  const json = await asJson(res);
  if (!res.ok || !json.success) throw new Error(json.error || 'No se pudo obtener voluntarios');
  // json.voluntarios: [{id, nombre}]
  return {
    titulo: json.evento_titulo,
    total: json.total ?? (json.voluntarios?.length || 0),
    lista: Array.isArray(json.voluntarios) ? json.voluntarios : []
  };
}

// =======================
// Render detalle
// =======================
function render(evt) {
  pageTitle.textContent = evt.titulo || 'Detalle del evento';

  const imgs = Array.isArray(evt.imagenes) ? evt.imagenes : [];
  const cover = (evt.imagenPrincipal && evt.imagenPrincipal.url) || imgs[0] || null;
  const thumbs = imgs.slice(1, 4); // 3 miniaturas
  const fechaIni = evt.fecha_inicio ? new Date(evt.fecha_inicio).toLocaleString() : '—';
  const fechaFin = evt.fecha_final ? new Date(evt.fecha_final).toLocaleString() : null;
  const abierto = !!evt.inscripcion_abierta;

  detalle.innerHTML = `
    <div class="space-y-5">
      <!-- Hero grande -->
      <div class="hero">
        ${ cover
            ? `<img src="${cover}" alt="cover">`
            : `<div class="w-full h-full grid place-content-center text-gray-400">Sin imagen</div>` }
        <div class="title-wrap">
          <div class="tagline">Detalle del evento</div>
          <h1>${evt.titulo ? evt.titulo : 'Evento'}</h1>
        </div>
      </div>

      <!-- Thumbs: 3 pequeñas (si hay) -->
      <div class="thumbs">
        ${[0,1,2].map(i => `
          <div class="thumb">
            ${ thumbs[i]
                ? `<img src="${thumbs[i]}" alt="img-${i+1}">`
                : `<div class="w-full h-full grid place-content-center text-gray-300">—</div>` }
          </div>
        `).join('')}
      </div>

      <!-- Badges -->
      <div class="flex flex-wrap items-center gap-2 pt-1">
        <span class="pill pill-blue">
          <i class="fa-solid fa-shapes"></i> ${evt.tipo_evento || 'Evento'}
        </span>
        <span class="pill ${abierto ? 'pill-green' : 'pill-blue'}">
          <i class="fa-solid ${abierto ? 'fa-unlock' : 'fa-lock'}"></i> ${abierto ? 'Inscripción abierta' : 'Inscripciones cerradas'}
        </span>
      </div>

      <!-- Info -->
      <div class="info-grid">
        <div class="info-item">
          <div class="info-ico"><i class="fa-regular fa-calendar"></i></div>
          <div>
            <div class="info-lab">Fecha</div>
            <div class="info-val">${fechaIni}${fechaFin ? ' — ' + fechaFin : ''}</div>
          </div>
        </div>

        <div class="info-item">
          <div class="info-ico"><i class="fa-solid fa-users"></i></div>
          <div>
            <div class="info-lab">Capacidad</div>
            <div class="info-val">${evt.capacidad_max ?? '—'}</div>
          </div>
        </div>

        <div class="info-item">
          <div class="info-ico"><i class="fa-solid fa-location-dot"></i></div>
          <div>
            <div class="info-lab">Dirección</div>
            <div class="info-val">${evt.locacion || '—'}</div>
          </div>
        </div>

        ${ evt.lat && evt.lng
            ? `<div class="info-item">
                 <div class="info-ico"><i class="fa-solid fa-map"></i></div>
                 <div>
                   <div class="info-lab">Coordenadas</div>
                   <div class="info-val">${evt.lat}, ${evt.lng}</div>
                 </div>
               </div>`
            : '' }
      </div>

      <!-- Descripción -->
      <div class="rounded-xl border border-gray-200 bg-white p-4">
        <div class="info-lab mb-1">Descripción</div>
        <div class="text-gray-700 leading-6 whitespace-pre-line">${evt.descripcion || 'Sin descripción'}</div>
      </div>
    </div>
  `;

  // Botones (solo ONG)
  headerActions.innerHTML = '';
  if (tipoUsuario === 'ONG') {
    const btnEditar = document.createElement('a');
    btnEditar.className = 'px-4 py-2 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white';
    btnEditar.textContent = 'Editar';
    btnEditar.href = `/eventos/editar?id=${evt.id}`;

    const btnEliminar = document.createElement('button');
    btnEliminar.className = 'px-4 py-2 rounded-lg bg-rose-600 hover:bg-rose-700 text-white';
    btnEliminar.textContent = 'Eliminar';
    btnEliminar.onclick = eliminarEvento;

    headerActions.append(btnEditar, btnEliminar);
  }
}

// =======================
// Render participantes
// =======================
function renderParticipantes(data) {
  // Mostrar sección
  partSection.classList.remove('hidden');

  // Total
  totalPartEl.textContent = data.total || data.lista.length || 0;

  // ¿Yo participo?
  const yo = currentUserId && data.lista.some(v => String(v.id) === String(currentUserId));
  if (yo) {
    const nombre = (localStorage.getItem('nombre_usuario') || 'Tú');
    yoText.textContent = `${nombre} está participando en este evento`;
    yoBadge.classList.remove('hidden');
  } else {
    yoBadge.classList.add('hidden');
  }

  // Tabla
  if (!data.lista.length) {
    partBody.innerHTML = `<tr><td colspan="3" class="px-4 py-4 text-center text-gray-500">Sin participantes registrados.</td></tr>`;
    return;
  }

  partBody.innerHTML = data.lista.map((p, i) => `
    <tr>
      <td class="py-2 px-4">${i + 1}</td>
      <td class="py-2 px-4">${p.id}</td>
      <td class="py-2 px-4">${p.nombre || '—'}</td>
    </tr>
  `).join('');
}

// =======================
// eliminar
// =======================
async function eliminarEvento() {
  const ok = confirm('¿Seguro que deseas eliminar este evento? Esta acción no se puede deshacer.');
  if (!ok) return;

  const url = API(`/api/eventos/${eventoId}`);
  const res = await fetch(url, { method: 'DELETE', headers: { 'Authorization': `Bearer ${token}` } });
  const json = await asJson(res);

  if (!res.ok || !json.success) {
    alert(`No se pudo eliminar: ${json.error || res.statusText}`);
    return;
  }
  alert('Evento eliminado.');
  location.href = '/home-ong';
}

// =======================
// init
// =======================
(async () => {
  try {
    const [evt, participantes] = await Promise.all([
      fetchDetalle(),
      fetchVoluntarios()
    ]);
    render(evt);
    renderParticipantes(participantes);
  } catch (e) {
    console.error(e);
    detalle.innerHTML = `<p class="text-center text-red-500">${e.message}</p>`;
    // Si falla voluntarios (403 porque no es ONG dueña), al menos renderiza detalle
    try {
      const evt = await fetchDetalle();
      render(evt);
    } catch(_) {}
  }
})();
