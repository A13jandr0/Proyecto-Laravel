// public/scripts/home-ong.js
// Lista tus eventos y mega-eventos en /home-ong con filtros y “flash” de éxito
(function () {
  'use strict';

  // ====================== Config ======================
  const API_BASE_URL =
    (window.API_BASE_URL ||
      document.querySelector('meta[name="api-base"]')?.content ||
      window.location.origin).replace(/\/+$/, '');

  // Detectar si la página usa AdminLTE (clase en <body>)
  const IS_ADMINLTE = document.body.classList.contains('sidebar-mini');

  // Token (Bearer)
  const token = localStorage.getItem('token') || '';
  if (!token) {
    alert('Debes iniciar sesión.');
    window.location.href = '/';
    return;
  }

  // ====================== DOM ======================
  const $ = (id) => document.getElementById(id);
  const container = $('eventsContainer');
  const filtroEstado = $('filtroEstado');
  const filtroTexto = $('filtroTexto');
  const verSelect = $('verSelect'); // (si no existe, se asume 'todos')
  const orgNameEl = $('orgName');

  // Saludo “Hola, fundacion_msi_”
  (function greet() {
    const name =
      localStorage.getItem('nombre_usuario') ||
      localStorage.getItem('org_name') ||
      'fundacion_msi_';
    if (orgNameEl) orgNameEl.textContent = name;
  })();

  // ====================== Utils ======================
  async function safeJson(res) {
    const ct = res.headers.get('content-type') || '';
    if (ct.includes('application/json')) return res.json();
    const text = await res.text();
    return { success: res.ok, message: text };
  }

  function fmtFecha(v) {
    if (!v) return '';
    const d = new Date(v);
    return isNaN(d) ? '' : d.toLocaleString();
  }

  function pickCover(arrOrObj) {
    if (Array.isArray(arrOrObj) && arrOrObj.length) {
      const first = arrOrObj[0];
      if (typeof first === 'string') return first;
      if (first?.url) return first.url;
    }
    if (arrOrObj && typeof arrOrObj === 'object' && arrOrObj.url) return arrOrObj.url;
    return null;
  }

  function mapCard(item, kind) {
    // kind: 'evento' | 'mega'
    const isMega = kind === 'mega';
    const id = item._id ?? item.id ?? item.uuid ?? '';
    const titulo = item.titulo || item.nombre || '(sin título)';
    const descripcion = item.descripcion || item.resumen || '';
    const estado = (item.estado || 'borrador').toLowerCase();

    const fecha =
      item.fecha_inicio ||
      item.fechaInicio ||
      item.fecha ||
      item.created_at ||
      item.createdAt ||
      null;

    const cover =
      pickCover(item.imagenes) ||
      pickCover(item.imagenPrincipal) ||
      pickCover(item.covers) ||
      item.portada ||
      null;

    const tipoLabel = isMega ? 'Mega evento' : 'Evento';

    const detailUrl = isMega
      ? (window.ROUTES_MEGA_DETALLE || '#')
      : `/eventos/detalle?id=${encodeURIComponent(id)}`;

    const editUrl = isMega
      ? (window.ROUTES_MEGA_EDIT || '#')
      : `/eventos/editar?id=${encodeURIComponent(id)}`;

    return {
      id,
      titulo,
      descripcion,
      estado,
      fecha,
      cover,
      tipoLabel,
      isMega,
      detailUrl,
      editUrl,
    };
  }

  // ====================== Render Tarjeta ======================
  // --- Version AdminLTE (Bootstrap) ---
  function renderCardAdminLTE(c) {
    const estadoClass =
      c.estado === 'publicado' ? 'success' : c.estado === 'borrador' ? 'secondary' : 'danger';

    const img = c.cover
      ? `<img src="${c.cover}" class="card-img-top" alt="">`
      : `<div class="card-img-top d-flex align-items-center justify-content-center bg-light text-muted" style="height: 10rem">Sin imagen</div>`;

    const editarBtn = c.isMega
      ? `<a href="${c.editUrl}" class="btn btn-sm btn-outline-secondary disabled" title="Pendiente"><i class="fas fa-pen mr-1"></i> Editar</a>`
      : `<a href="${c.editUrl}" class="btn btn-sm btn-outline-secondary"><i class="fas fa-pen mr-1"></i> Editar</a>`;

    const detalleBtn = c.isMega
      ? `<a href="${c.detailUrl}" class="btn btn-sm btn-outline-primary" title="Pendiente"><i class="fas fa-eye mr-1"></i> Detalle</a>`
      : `<a href="${c.detailUrl}" class="btn btn-sm btn-outline-primary"><i class="fas fa-eye mr-1"></i> Detalle</a>`;

    return `
      <div class="col-sm-6 col-lg-4 col-xl-3 d-flex align-items-stretch">
        <div class="card card-outline card-${estadoClass} w-100">
          ${img}
          <div class="card-header">
            <h3 class="card-title" title="${escapeHtml(c.titulo)}">
              <i class="far fa-calendar-alt mr-1"></i> ${escapeHtml(c.titulo)}
            </h3>
            <div class="card-tools">
              <span class="badge badge-${estadoClass} text-uppercase">${escapeHtml(c.estado)}</span>
            </div>
          </div>
          <div class="card-body">
            <span class="badge badge-info mb-2">${c.tipoLabel}</span>
            <p class="text-muted mb-2"><i class="far fa-clock mr-1"></i> ${fmtFecha(c.fecha) || '—'}</p>
            <p class="mb-0" style="display:-webkit-box;-webkit-line-clamp:3;-webkit-box-orient:vertical;overflow:hidden;">
              ${escapeHtml(c.descripcion || '')}
            </p>
          </div>
          <div class="card-footer d-flex justify-content-between">
            ${detalleBtn}
            ${editarBtn}
          </div>
        </div>
      </div>
    `;
  }

  // --- Versión Tailwind (fallback si no hay AdminLTE) ---
  function renderCardTailwind(c) {
    const img = c.cover
      ? `<img src="${c.cover}" class="w-full h-40 object-cover grayscale-[15%]">`
      : `<div class="w-full h-40 grid place-content-center bg-gray-100 text-gray-400">Sin imagen</div>`;

    const editarBtn = c.isMega
      ? `<a href="${c.editUrl}" class="px-3 py-1.5 rounded-md text-white bg-gray-400 cursor-not-allowed" title="Pendiente">Editar</a>`
      : `<a href="${c.editUrl}" class="px-3 py-1.5 rounded-md text-white bg-indigo-600 hover:bg-indigo-700">Editar</a>`;

    const detalleBtn = `<a href="${c.detailUrl}" class="px-3 py-1.5 rounded-md border border-gray-300 text-gray-700 hover:bg-gray-50">Detalle</a>`;

    return `
      <article class="card bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden hover:shadow-md transition">
        <div class="bg-gray-50">${img}</div>
        <div class="p-4">
          <div class="flex items-center justify-between mb-2">
            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs bg-cyan-100 text-cyan-700">${c.tipoLabel}</span>
            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs bg-emerald-100 text-emerald-700">${c.estado}</span>
          </div>
          <h3 class="font-semibold text-gray-900">${escapeHtml(c.titulo)}</h3>
          <p class="text-sm text-gray-600" style="display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;">${escapeHtml(c.descripcion || '')}</p>
          <div class="mt-2 text-xs text-gray-500 flex items-center gap-2">
            <i class="far fa-calendar-alt"></i>
            <span>${fmtFecha(c.fecha)}</span>
          </div>
          <div class="mt-3 flex items-center gap-2">
            ${detalleBtn}
            ${editarBtn}
          </div>
        </div>
      </article>
    `;
  }

  const renderCard = IS_ADMINLTE ? renderCardAdminLTE : renderCardTailwind;

  function renderEmpty(msg) {
    if (IS_ADMINLTE) {
      container.innerHTML = `
        <div class="col-12">
          <div class="alert alert-light border text-center my-2">${msg}</div>
        </div>
      `;
    } else {
      container.innerHTML = `
        <div class="col-span-full text-center py-10 text-gray-500 border rounded-xl bg-white">${msg}</div>
      `;
    }
  }

  // Para evitar XSS al inyectar strings
  function escapeHtml(s = '') {
    return String(s)
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;')
      .replace(/'/g, '&#39;');
  }

  // ====================== Carga de datos ======================
  async function fetchMisEventos() {
    try {
      const res = await fetch(`${API_BASE_URL}/api/eventos/mis`, {
        headers: { Authorization: `Bearer ${token}` },
        credentials: 'include',
      });
      const data = await safeJson(res);
      if (!res.ok || data.success === false) return [];
      const arr = Array.isArray(data.eventos) ? data.eventos : (Array.isArray(data) ? data : []);
      return arr.map((e) => mapCard(e, 'evento'));
    } catch {
      return [];
    }
  }

  async function fetchMisMegaEventos() {
    try {
      let res = await fetch(`${API_BASE_URL}/api/mega-eventos/mis`, {
        headers: { Authorization: `Bearer ${token}` },
        credentials: 'include',
      });
      if (res.status === 404) {
        res = await fetch(`${API_BASE_URL}/api/mega-eventos?mine=1`, {
          headers: { Authorization: `Bearer ${token}` },
          credentials: 'include',
        });
      }
      const data = await safeJson(res);
      if (!res.ok || data.success === false) return [];
      const lista = data.megas || data.items || data.data || data || [];
      return (Array.isArray(lista) ? lista : []).map((m) => mapCard(m, 'mega'));
    } catch {
      return [];
    }
  }

  // ====================== Estado local ======================
  let ALL = { eventos: [], mega: [] };

  function getVerValue() {
    return verSelect?.value || 'todos';
  }

  function applyFilters() {
    const ver = getVerValue(); // 'eventos' | 'mega' | 'todos'
    const est = (filtroEstado?.value || 'todos').toLowerCase();
    const q = (filtroTexto?.value || '').trim().toLowerCase();

    let src = [];
    if (ver === 'eventos') src = ALL.eventos;
    else if (ver === 'mega') src = ALL.mega;
    else src = [...ALL.mega, ...ALL.eventos];

    const filtered = src.filter((c) => {
      const okEstado = est === 'todos' || (c.estado || '').toLowerCase() === est;
      const okTexto = !q || (c.titulo || '').toLowerCase().includes(q);
      return okEstado && okTexto;
    });

    if (!filtered.length) {
      renderEmpty('No hay elementos con esos filtros.');
      return;
    }

    // Pintar tarjetas
    container.innerHTML = filtered.map(renderCard).join('');
  }

  // ====================== Flash de éxito ======================
  function maybeShowFlash() {
    const raw = sessionStorage.getItem('UNI2_FLASH');
    if (!raw) return;
    sessionStorage.removeItem('UNI2_FLASH');

    try {
      const f = JSON.parse(raw);
      if (f?.type !== 'success') return;

      const title =
        f.entity === 'mega' ? 'Mega evento creado correctamente.' : 'Evento creado correctamente.';

      if (IS_ADMINLTE) {
        const alert = document.createElement('div');
        alert.className = 'alert alert-success alert-dismissible fade show';
        alert.setAttribute('role', 'alert');
        alert.innerHTML = `
          <i class="fas fa-check-circle mr-1"></i> <strong>${title}</strong>
          <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>`;
        // Insertar antes del grid (container está dentro de un .row)
        container.parentElement?.insertBefore(alert, container);
        // Auto-cierre en 4s
        setTimeout(() => {
          if (alert.classList.contains('show')) {
            $(alert).alert ? $(alert).alert('close') : alert.remove();
          }
        }, 4000);
      } else {
        const banner = document.createElement('div');
        banner.className =
          'mb-4 p-3 rounded-lg border bg-emerald-50 border-emerald-200 text-emerald-800';
        banner.innerHTML = `
          <div class="flex items-center gap-2">
            <i class="fa-solid fa-circle-check"></i>
            <strong>${title}</strong>
          </div>`;
        container.parentElement?.insertBefore(banner, container);
        setTimeout(() => banner.remove(), 4000);
      }

      // Si vino el objeto “mega”, lo añadimos visualmente al comienzo
      if (f.entity === 'mega' && f.mega) {
        const preview = mapCard(f.mega, 'mega');
        container.insertAdjacentHTML('afterbegin', renderCard(preview));
      }
    } catch {
      /* ignorar */
    }
  }

  // ====================== Listeners ======================
  filtroEstado?.addEventListener('change', applyFilters);
  filtroTexto?.addEventListener('input', applyFilters);
  verSelect?.addEventListener('change', applyFilters);

  // ====================== Init ======================
  (async function init() {
    if (IS_ADMINLTE) {
      container.innerHTML = `
        <div class="col-12">
          <div class="text-center text-muted py-4">Cargando…</div>
        </div>`;
    } else {
      container.innerHTML =
        '<div class="col-span-full text-center py-8 text-gray-500">Cargando…</div>';
    }

    const [evs, megs] = await Promise.all([fetchMisEventos(), fetchMisMegaEventos()]);
    ALL.eventos = evs;
    ALL.mega = megs;

    maybeShowFlash();
    applyFilters();
  })();
})();
