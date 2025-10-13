// public/scripts/events/estadistica-evento.js
document.addEventListener('DOMContentLoaded', async () => {
  const API_BASE = (window.API_BASE_URL || window.location.origin).replace(/\/+$/, '');
  const token       = localStorage.getItem('token');
  const ongId       = localStorage.getItem('sqlUserId');
  const tipoUsuario = (localStorage.getItem('tipo_usuario') || '').toUpperCase();
  const qs          = new URLSearchParams(location.search);
  const eventoId    = qs.get('id');

  const statsSection = document.getElementById('stats-container');

  // Solo ONG ve estadísticas
  if (tipoUsuario !== 'ONG') { statsSection?.classList.add('hidden'); return; }
  if (!token || !eventoId || !ongId) { statsSection?.classList.add('hidden'); return; }

  try {
    const res = await fetch(`${API_BASE}/api/eventos/${encodeURIComponent(eventoId)}/estadisticas`, {
      headers: { Authorization: `Bearer ${token}` },
    });

    if (!res.ok) { statsSection?.classList.add('hidden'); return; }

    const { estadisticas, success } = await res.json();
    if (!success || !estadisticas) { statsSection?.classList.add('hidden'); return; }

    const e = estadisticas;

    // Evento
    document.getElementById('stats-titulo').textContent      = e.evento?.titulo || '(Sin título)';
    document.getElementById('stats-fechaInicio').textContent = e.evento?.fechaInicio ? new Date(e.evento.fechaInicio).toLocaleString() : '—';
    document.getElementById('stats-estado').textContent      = e.evento?.estado || '—';

    // Participación
    document.getElementById('stats-totalInscritos').textContent       = e.participacion?.totalInscritos ?? 0;
    document.getElementById('stats-totalAsistentes').textContent      = e.participacion?.totalAsistentes ?? 0;
    document.getElementById('stats-porcentajeAsistencia').textContent = e.participacion?.porcentajeAsistencia ?? 0;
    document.getElementById('stats-capacidadMaxima').textContent      = e.participacion?.capacidadMaxima ?? '—';
    document.getElementById('stats-espaciosDisponibles').textContent  = e.participacion?.espaciosDisponibles ?? '—';

    const ulTiposP = document.getElementById('stats-participantesPorTipo');
    ulTiposP.innerHTML = '';
    Object.entries(e.participacion?.participantesPorTipo || {}).forEach(([tipo, cnt]) => {
      ulTiposP.insertAdjacentHTML('beforeend', `<li>${tipo}: ${cnt}</li>`);
    });

    // Contenido
    document.getElementById('stats-totalImagenes').textContent = e.contenido?.totalImagenes ?? 0;
    const ulTiposI = document.getElementById('stats-tiposImagenes');
    ulTiposI.innerHTML = '';
    Object.entries(e.contenido?.tiposImagenes || {}).forEach(([tipo, cnt]) => {
      ulTiposI.insertAdjacentHTML('beforeend', `<li>${tipo}: ${cnt}</li>`);
    });

    // Empresas
    document.getElementById('stats-totalPatrocinadoras').textContent = e.empresas?.totalPatrocinadoras ?? 0;
    document.getElementById('stats-totalAuspiciadoras').textContent  = e.empresas?.totalAuspiciadoras ?? 0;

  } catch (_) {
    statsSection?.classList.add('hidden');
  }
});
