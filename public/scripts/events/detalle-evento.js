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
  detalle.innerHTML = '<div class="alert alert-danger m-3">ID no especificado.</div>';
  throw new Error('ID no especificado');
}

if (volverBtn) {
  volverBtn.onclick = () => history.length > 1 ? history.back() : (location.href = '/home-ong');
}

// ---------- Utils ----------
async function asJson(res) {
  const ct = res.headers.get('content-type') || '';
  if (ct.includes('application/json')) return res.json();
  const txt = await res.text();
  throw new Error(`Respuesta no JSON (${res.status}): ${txt.slice(0,120)}`);
}
function esc(s=''){ return String(s).replace(/[&<>"]/g, m=>({ '&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;' }[m])); }

// ---------- API ----------
async function fetchDetalle() {
  const url = API(`/api/eventos/${eventoId}`);
  const res = await fetch(url, {
    headers: { 'Authorization': `Bearer ${token}`, 'Accept': 'application/json' }
  });
  const json = await asJson(res);
  if (!res.ok || json.success === false || !json.evento) throw new Error(json.error || 'Sin datos');
  return json.evento;
}

async function fetchVoluntarios() {
  const url = API(`/api/eventos/${eventoId}/voluntarios`);
  const res = await fetch(url, { headers: { 'Authorization': `Bearer ${token}`, 'Accept': 'application/json' } });
  const json = await asJson(res);
  if (!res.ok || json.success === false) throw new Error(json.error || 'No se pudo obtener voluntarios');
  return {
    titulo: json.evento_titulo,
    total: json.total ?? (json.voluntarios?.length || 0),
    lista: Array.isArray(json.voluntarios) ? json.voluntarios : []
  };
}

// ---------- Render detalle ----------
function render(evt) {
  pageTitle.textContent = evt.titulo || 'Detalle del evento';

  const imgs = Array.isArray(evt.imagenes) ? evt.imagenes : [];
  const cover = (evt.imagenPrincipal && evt.imagenPrincipal.url) || imgs[0] || null;
  const thumbs = imgs.slice(1, 4); // 3 miniaturas
  const fechaIni = evt.fecha_inicio ? new Date(evt.fecha_inicio).toLocaleString() : '—';
  const fechaFin = evt.fecha_final ? new Date(evt.fecha_final).toLocaleString() : null;
  const abierto = !!evt.inscripcion_abierta;

  detalle.innerHTML = `
    <div class="card-body">
      <div class="row">
        <div class="col-lg-8 mb-3">
          ${cover
            ? `<img src="${esc(cover)}" class="img-fluid rounded w-100" style="max-height:360px;object-fit:cover;" alt="cover">`
            : `<div class="bg-light border rounded d-flex align-items-center justify-content-center" style="height:360px">Sin imagen</div>`
          }
          <div class="mt-2 d-flex flex-wrap">
            ${[0,1,2].map(i => thumbs[i]
              ? `<img src="${esc(thumbs[i])}" class="img-thumb" alt="thumb-${i+1}" style="width:160px;height:110px;object-fit:cover;border-radius:.5rem;border:1px solid #dee2e6;margin-right:.5rem;margin-bottom:.5rem;">`
              : `<div class="bg-light border rounded d-flex align-items-center justify-content-center" style="width:160px;height:110px;margin-right:.5rem;margin-bottom:.5rem;">—</div>`
            ).join('')}
          </div>
        </div>

        <div class="col-lg-4">
          <h3 class="mb-2">${esc(evt.titulo || 'Evento')}</h3>
          <div class="mb-3">
            <span class="badge badge-info mr-2"><i class="fas fa-shapes mr-1"></i>${esc(evt.tipo_evento || 'Evento')}</span>
            <span class="badge ${abierto ? 'badge-success' : 'badge-secondary'}">
              <i class="fas ${abierto ? 'fa-unlock' : 'fa-lock'} mr-1"></i>${abierto ? 'Inscripción abierta' : 'Inscripciones cerradas'}
            </span>
          </div>

          <ul class="list-group mb-3">
            <li class="list-group-item d-flex justify-content-between align-items-center">
              <span><i class="far fa-calendar mr-2"></i>Fecha</span>
              <span>${esc(fechaIni)}${fechaFin ? ' — ' + esc(fechaFin) : ''}</span>
            </li>
            <li class="list-group-item d-flex justify-content-between align-items-center">
              <span><i class="fas fa-users mr-2"></i>Capacidad</span>
              <span>${evt.capacidad_max ?? '—'}</span>
            </li>
            <li class="list-group-item">
              <i class="fas fa-location-dot mr-2"></i><strong>Dirección:</strong>
              <div class="mt-1">${esc(evt.locacion || '—')}</div>
              ${ (evt.lat && evt.lng)
                  ? `<small class="text-muted">(${evt.lat}, ${evt.lng})</small>`
                  : '' }
            </li>
            ${ evt.fecha_limite_inscripcion
                ? `<li class="list-group-item d-flex justify-content-between align-items-center">
                    <span><i class="far fa-clock mr-2"></i>Límite inscripción</span>
                    <span>${esc(new Date(evt.fecha_limite_inscripcion).toLocaleString())}</span>
                  </li>` : '' }
          </ul>

          <div class="mb-3">
            <h6 class="text-muted mb-1">Descripción</h6>
            <div class="border rounded p-3" style="white-space:pre-line">${esc(evt.descripcion || 'Sin descripción')}</div>
          </div>
        </div>
      </div>
    </div>
  `;

  // Botones (solo ONG)
  headerActions.innerHTML = '';
  if (tipoUsuario === 'ONG') {
    const btnEditar = document.createElement('a');
    btnEditar.className = 'btn btn-outline-primary btn-sm mr-2';
    btnEditar.textContent = 'Editar';
    btnEditar.href = `/eventos/editar?id=${evt.id}`;

    const btnEliminar = document.createElement('button');
    btnEliminar.className = 'btn btn-danger btn-sm';
    btnEliminar.textContent = 'Eliminar';
    btnEliminar.onclick = eliminarEvento;

    headerActions.append(btnEditar, btnEliminar);
  }
}

// ---------- Render participantes ----------
function renderParticipantes(data) {
  partSection.classList.remove('d-none'); // Bootstrap

  totalPartEl.textContent = data.total || data.lista.length || 0;

  const yo = currentUserId && data.lista.some(v => String(v.id) === String(currentUserId));
  if (yo) {
    const nombre = (localStorage.getItem('nombre_usuario') || 'Tú');
    yoText.textContent = `${nombre} está participando en este evento`;
    yoBadge.classList.remove('d-none');
  } else {
    yoBadge.classList.add('d-none');
  }

  if (!data.lista.length) {
    partBody.innerHTML = `<tr><td colspan="3" class="text-center text-muted py-3">Sin participantes registrados.</td></tr>`;
    return;
  }

  partBody.innerHTML = data.lista.map((p, i) => `
    <tr>
      <td>${i + 1}</td>
      <td>${esc(p.id)}</td>
      <td>${esc(p.nombre || '—')}</td>
    </tr>
  `).join('');
}

// ---------- eliminar ----------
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

// ---------- init ----------
(async () => {
  try {
    const [evt, participantes] = await Promise.all([ fetchDetalle(), fetchVoluntarios() ]);
    render(evt);
    renderParticipantes(participantes);
  } catch (e) {
    console.error(e);
    detalle.innerHTML = `<div class="alert alert-danger m-3">${e.message}</div>`;
    // Intentar al menos el detalle si falló voluntarios (permisos)
    try {
      const evt = await fetchDetalle();
      render(evt);
    } catch(_) {}
  }
})();
