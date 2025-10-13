// public/scripts/home-ong.js
// Lista tus eventos y mega-eventos en /home-ong con filtros y “flash” de éxito
(function () {
  'use strict';

  // ====== Config ======
  const API_BASE_URL =
    (window.API_BASE_URL ||
      document.querySelector('meta[name="api-base"]')?.content ||
      window.location.origin).replace(/\/+$/, '');

  const token = localStorage.getItem('token') || '';
  if (!token) {
    alert('Debes iniciar sesión.');
    window.location.href = '/';
    return;
  }

  // ====== DOM ======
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

  // ====== Utils ======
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
    if (Array.isArray(arrOrObj) && arrOrObj.length) return arrOrObj[0];
    if (arrOrObj && typeof arrOrObj === 'object' && arrOrObj.url) return arrOrObj.url;
    return null;
  }

  function mapCard(item, kind) {
    // kind: 'evento' | 'mega'
    const isMega = kind === 'mega';
    const id = item._id ?? item.id ?? item.uuid ?? '';
    const titulo = item.titulo || '(sin título)';
    const descripcion = item.descripcion || '';
    const estado = item.estado || 'borrador';

    const fecha =
      item.fecha_inicio ||
      item.fechaInicio ||
      item.fecha ||
      null;

    const cover =
      pickCover(item.imagenes) ||
      pickCover(item.imagenPrincipal) ||
      null;

    const tipoLabel = isMega ? 'Mega evento' : 'Evento';

    const detailUrl = isMega
      ? (window.ROUTES_MEGA_DETALLE || '#') // si tienes una vista de detalle de mega, ajusta aquí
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

  function renderCard(c) {
    const img = c.cover
      ? `<img src="${c.cover}" class="w-full h-40 object-cover grayscale-[15%]">`
      : `<div class="w-full h-40 grid place-content-center bg-gray-100 text-gray-400">Sin imagen</div>`;

    const editarBtn = c.isMega
      ? `<a href="${c.editUrl}" class="px-3 py-1.5 rounded-md text-white bg-gray-400 cursor-not-allowed" title="Pendiente">Editar</a>`
      : `<a href="${c.editUrl}" class="px-3 py-1.5 rounded-md text-white bg-indigo-600 hover:bg-indigo-700">Editar</a>`;

    const detalleBtn = c.isMega
      ? `<a href="${c.detailUrl}" class="px-3 py-1.5 rounded-md border border-gray-300 text-gray-700 hover:bg-gray-50" title="Pendiente">Detalle</a>`
      : `<a href="${c.detailUrl}" class="px-3 py-1.5 rounded-md border border-gray-300 text-gray-700 hover:bg-gray-50">Detalle</a>`;

    return `
      <article class="card bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden hover:shadow-md transition">
        <div class="bg-gray-50">${img}</div>
        <div class="p-4">
          <div class="flex items-center justify-between mb-2">
            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs bg-cyan-100 text-cyan-700">${c.tipoLabel}</span>
            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs bg-emerald-100 text-emerald-700">${c.estado}</span>
          </div>
          <h3 class="font-semibold text-gray-900">${c.titulo}</h3>
          <p class="text-sm text-gray-600 line-clamp-2">${c.descripcion || ''}</p>
          <div class="mt-2 text-xs text-gray-500 flex items-center gap-2">
            <i class="fa-regular fa-calendar"></i>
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

  function renderEmpty(msg) {
    container.innerHTML = `
      <div class="col-span-full text-center py-10 text-gray-500 border rounded-xl bg-white">${msg}</div>
    `;
  }

  // ====== Carga de datos ======
  async function fetchMisEventos() {
    try {
      const res = await fetch(`${API_BASE_URL}/api/eventos/mis`, {
        headers: { Authorization: `Bearer ${token}` },
      });
      const data = await safeJson(res);
      if (!res.ok || !data.success) return [];
      const arr = Array.isArray(data.eventos) ? data.eventos : [];
      return arr.map((e) => mapCard(e, 'evento'));
    } catch {
      return [];
    }
  }

  async function fetchMisMegaEventos() {
    // Se intenta /api/mega-eventos/mis (principal). Si falla, intenta /api/mega-eventos?mine=1
    try {
      let res = await fetch(`${API_BASE_URL}/api/mega-eventos/mis`, {
        headers: { Authorization: `Bearer ${token}` },
      });
      if (res.status === 404) {
        res = await fetch(`${API_BASE_URL}/api/mega-eventos?mine=1`, {
          headers: { Authorization: `Bearer ${token}` },
        });
      }
      const data = await safeJson(res);
      if (!res.ok || data.success === false) return [];
      const lista = data.megas || data.items || data.data || [];
      return lista.map((m) => mapCard(m, 'mega'));
    } catch {
      return [];
    }
  }

  // ====== Estado local ======
  let ALL = {
    eventos: [],
    mega: [],
  };

  function getVerValue() {
    const v = verSelect?.value || 'todos';
    return v;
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

    container.innerHTML = filtered.map(renderCard).join('');
  }

  // ====== Flash de éxito (después de crear Mega)
  function maybeShowFlash() {
    const raw = sessionStorage.getItem('UNI2_FLASH');
    if (!raw) return;
    sessionStorage.removeItem('UNI2_FLASH');

    try {
      const f = JSON.parse(raw);
      if (f?.type !== 'success') return;

      // Banner
      const banner = document.createElement('div');
      banner.className =
        'mb-4 p-3 rounded-lg border bg-emerald-50 border-emerald-200 text-emerald-800';
      const title =
        f.entity === 'mega' ? 'Mega evento creado correctamente.' : 'Evento creado correctamente.';
      banner.innerHTML = `
        <div class="flex items-center gap-2">
          <i class="fa-solid fa-circle-check"></i>
          <strong>${title}</strong>
        </div>
      `;
      container.parentElement?.insertBefore(banner, container);

      // Si vino el objeto “mega”, lo añadimos visualmente al comienzo
      if (f.entity === 'mega' && f.mega) {
        const preview = mapCard(f.mega, 'mega');
        container.insertAdjacentHTML('afterbegin', renderCard(preview));
      }
    } catch {
      /* ignorar */
    }
  }

  // ====== Listeners ======
  filtroEstado?.addEventListener('change', applyFilters);
  filtroTexto?.addEventListener('input', applyFilters);
  verSelect?.addEventListener('change', applyFilters);

  // ====== Init ======
  (async function init() {
    container.innerHTML =
      '<div class="col-span-full text-center py-8 text-gray-500">Cargando…</div>';

    const [evs, megs] = await Promise.all([fetchMisEventos(), fetchMisMegaEventos()]);
    ALL.eventos = evs;
    ALL.mega = megs;

    maybeShowFlash();
    applyFilters();
  })();
})();
