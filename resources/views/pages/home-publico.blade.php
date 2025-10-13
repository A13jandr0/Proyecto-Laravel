<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <meta name="api-base" content="{{ url('') }}">
  <title>UNI2 • Home público</title>

  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
</head>
<body class="bg-gray-100 min-h-screen font-sans">
  <!-- Toast / Notificación -->
  <div id="notification" class="fixed top-4 right-4 p-3 rounded shadow hidden z-50"></div>

  <!-- Navbar -->
  <header class="bg-white border-b">
    <div class="max-w-7xl mx-auto px-4 py-3 flex items-center justify-between gap-3">
      <a href="/home-publico" class="flex items-center gap-3">
        <img src="{{ asset('assets/img/UNI2.png') }}" class="h-10 w-10 object-contain" alt="UNI2" />
        <div>
          <h1 class="font-bold text-xl text-cyan-700">UNI2</h1>
          <p class="text-xs text-gray-500 -mt-1">Eventos</p>
        </div>
      </a>

      <div class="flex-1 max-w-xl hidden md:block">
        <div class="relative">
          <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
          <input id="termino" class="w-full pl-9 pr-3 py-2 border rounded-full" placeholder="Buscar eventos..." />
        </div>
      </div>

      <!-- Grupo auth/perfil (se gestiona por JS según localStorage.token) -->
      <div class="flex gap-2 items-center">
        <div id="authBtns" class="flex gap-2">
          <a href="{{ route('login') }}" class="px-4 py-2 rounded-lg bg-cyan-600 text-white">Iniciar sesión</a>
          <a href="{{ route('register.user') }}" class="px-4 py-2 rounded-lg bg-gray-100">Registrarme</a>
        </div>
        <div id="profileBox" class="hidden items-center gap-3">
          <a id="profileBtn" href="/perfil" class="flex items-center gap-2 px-3 py-2 bg-gray-100 hover:bg-gray-200 rounded-full transition-all">
            <div id="userBubble" class="w-8 h-8 bg-gradient-to-r from-cyan-500 to-green-500 rounded-full flex items-center justify-center text-white font-semibold text-sm">U</div>
            <span id="userName" class="hidden sm:block text-sm font-medium text-gray-700"></span>
          </a>
          <button id="logoutBtn" class="p-2 text-gray-400 hover:text-red-500 hover:bg-red-50 rounded-full" title="Cerrar sesión">
            <i class="fa-solid fa-right-from-bracket"></i>
          </button>
        </div>
      </div>
    </div>
  </header>

  <main class="max-w-7xl mx-auto px-4 py-6">
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">

      <!-- Filtros -->
      <aside class="bg-white rounded-xl shadow-sm border p-5">
        <h3 class="font-semibold mb-4 flex items-center gap-2">
          <i class="fa-solid fa-sliders"></i> Filtros
        </h3>

        <label class="block text-sm font-medium text-gray-700 mb-2">Ver</label>
        <select id="tipoContenido" class="w-full px-3 py-2 border rounded-lg mb-4">
          <option value="eventos" selected>Eventos</option>
          <option value="megaeventos">Mega eventos</option>
          <option value="todos">Todos</option>
        </select>

        <div id="filtroTipoContainer">
          <label class="block text-sm font-medium text-gray-700 mb-2">Tipo de evento</label>
          <select id="tipo" class="w-full px-3 py-2 border rounded-lg mb-4">
            <option value="">Todos</option>
            <option value="cultural">Cultural</option>
            <option value="deportivo">Deportivo</option>
            <option value="educativo">Educativo</option>
            <option value="social">Social</option>
            <option value="ambiental">Ambiental</option>
            <option value="tecnologico">Tecnológico</option>
            <option value="salud">Salud</option>
            <option value="taller">Taller</option>
            <option value="otro">Otro</option>
          </select>
        </div>

        <label class="block text-sm font-medium text-gray-700 mb-2">Ciudad</label>
        <input id="ciudad" class="w-full px-3 py-2 border rounded-lg" placeholder="Buscar ciudad..." />
        
        <div id="filtroEstadoContainer" class="mt-4 hidden">
          <label class="block text-sm font-medium text-gray-700 mb-2">Estado (mega)</label>
          <select id="estadoMega" class="w-full px-3 py-2 border rounded-lg">
            <option value="todos">Todos</option>
            <option value="convocatoria">En Convocatoria</option>
            <option value="organizacion">En Organización</option>
          </select>
        </div>
      </aside>

      <!-- Feed -->
      <section class="lg:col-span-2">
        <div class="bg-white rounded-xl border p-5 mb-4 flex items-center justify-between">
          <h2 id="feedTitle" class="font-bold text-lg flex items-center gap-2">
            <i class="fa-regular fa-calendar"></i> Eventos disponibles
          </h2>
        </div>

        <div id="feed" class="space-y-4">
          <p class="text-center text-gray-500">Cargando…</p>
        </div>

        <div id="sentinel" class="h-1"></div>
      </section>

      <!-- Stats -->
      <aside class="bg-white rounded-xl shadow-sm border p-5">
        <h3 class="font-semibold mb-3">Estadísticas</h3>
        <div class="space-y-2">
          <div class="flex justify-between"><span>Total eventos</span><span id="totalEventos" class="font-semibold">0</span></div>
          <div class="flex justify-between"><span>Mega eventos</span><span id="totalMegaEventos" class="font-semibold">0</span></div>
          <div class="flex justify-between"><span>Mis participaciones</span><span id="misParticipaciones" class="font-semibold">0</span></div>
        </div>
      </aside>

    </div>
  </main>

  <script>
    // ====== Auth header (ocultar login/registro si hay token) ======
    (function headerAuth(){
      const token = localStorage.getItem('token');
      const name  = localStorage.getItem('nombre_usuario') || 'Usuario';
      if (token) {
        document.getElementById('authBtns').classList.add('hidden');
        const pb = document.getElementById('profileBox');
        pb.classList.remove('hidden');
        pb.classList.add('flex');
        document.getElementById('userName').textContent = name;
        document.getElementById('userBubble').textContent = (name[0] || 'U').toUpperCase();
        document.getElementById('logoutBtn').onclick = () => { localStorage.clear(); location.reload(); };
      }
    })();

    // ====== Base API ======
    function getBASE(){
      const meta = document.querySelector('meta[name="api-base"]');
      return (meta?.content || location.origin).replace(/\/+$/, '');
    }
    const BASE = getBASE();

    // ====== Estado/refs ======
    const feed = document.getElementById('feed');
    const tipoContenido = document.getElementById('tipoContenido');
    const qs = id => document.getElementById(id)?.value.trim();
    const fechaL = d => d ? new Date(d).toLocaleDateString() : '';
    const token = localStorage.getItem('token') || '';
    const tipoUsuario = (localStorage.getItem('tipo_usuario') || '').toLowerCase();
    const esIntegrante = ['integrante externo','integrante'].includes(tipoUsuario);

    let pagina = 1;
    let loading = false;
    let tipoSel = 'eventos';

    const normEvento = e => ({
      ...e,
      _id: e.id ?? e._id,
      fechaInicio: e.fecha_inicio ?? e.fechaInicio ?? e.fecha,
      tipoEvento: e.tipo_evento ?? e.tipoEvento ?? e.tipo,
      imagenPrincipal: e.imagenPrincipal ?? (Array.isArray(e.imagenes) && e.imagenes.length ? {url: e.imagenes[0]} : null),
      locacion: e.locacion || e.ubicacion || (e.ciudad ? {ciudad: e.ciudad} : null),
      inscripcion_abierta: (e.inscripcion_abierta ?? e.inscripcionAbierta ?? true) ? true : false,
    });

    function renderCards(list) {
      if (!list.length && pagina === 1) {
        feed.innerHTML = '<p class="text-center text-gray-500">No hay resultados.</p>';
        return;
      }
      if (pagina === 1) feed.innerHTML = '';

      list.forEach(ev => {
        const img = ev.imagenPrincipal?.url
          ? `<img src="${ev.imagenPrincipal.url}" class="h-48 w-full object-cover" alt="img">`
          : `<div class="h-48 w-full flex items-center justify-center bg-gray-100 text-gray-500">Sin imagen</div>`;

        const ciudad = ev.locacion?.ciudad || '';
        const abierto = !!ev.inscripcion_abierta;

        const body = `
          <div class="p-4 flex-1 flex flex-col">
            <div class="flex items-center gap-2 mb-2">
              <span class="text-xs bg-blue-100 text-blue-800 px-2 py-1 rounded-full">Evento</span>
              ${ev.tipoEvento ? `<span class="text-xs bg-cyan-100 text-cyan-800 px-2 py-1 rounded-full">${ev.tipoEvento}</span>` : ''}
              ${abierto ? `<span class="ml-auto text-xs bg-emerald-100 text-emerald-700 px-2 py-1 rounded-full">Inscr. abierta</span>` : `<span class="ml-auto text-xs bg-rose-100 text-rose-700 px-2 py-1 rounded-full">Inscripciones cerradas</span>`}
            </div>
            <h3 class="font-semibold text-lg mb-2 line-clamp-2">${ev.titulo || 'Sin título'}</h3>
            ${ev.fechaInicio ? `<p class="text-sm text-gray-600"><i class="fa-regular fa-calendar mr-1"></i>${fechaL(ev.fechaInicio)}</p>` : ''}
            ${ciudad ? `<p class="text-sm text-gray-600"><i class="fa-solid fa-location-dot mr-1"></i>${ciudad}</p>` : ''}
          </div>
        `;

        const btnHtml = token && esIntegrante && abierto
          ? `<div class="p-4 border-t border-gray-200">
               <button class="participarBtn w-full md:w-auto bg-gradient-to-r from-cyan-500 to-green-500 hover:from-cyan-600 hover:to-green-600 text-white font-medium py-2 px-6 rounded-lg"
                       data-id="${ev._id}" data-title="${ev.titulo || ''}">
                 Participar
               </button>
             </div>`
          : '';

        const card = document.createElement('article');
        card.className = 'bg-white border rounded-xl overflow-hidden shadow-sm hover:shadow-md transition flex flex-col cursor-pointer';
        card.innerHTML = img + body + btnHtml;

        card.addEventListener('click', (e) => {
          if (e.target.closest('button')) return;
          window.location.href = `/eventos/detalle?id=${ev._id}`;
        });

        const btn = card.querySelector('.participarBtn');
        if (btn) {
          btn.addEventListener('click', async (e) => {
            e.stopPropagation();
            await participar(ev._id, btn);
          });
        }

        feed.appendChild(card);
      });
    }

    function showToast(text, isError=false) {
      const n = document.getElementById('notification');
      n.innerHTML = text;
      n.className = `fixed top-4 right-4 p-3 rounded shadow z-50 ${isError ? 'bg-rose-100 text-rose-800' : 'bg-emerald-100 text-emerald-800'}`;
      n.classList.remove('hidden');
      clearTimeout(window.__toastTimer);
      window.__toastTimer = setTimeout(() => n.classList.add('hidden'), 3000);
    }

    async function fetchJSON(url) {
      const res = await fetch(url, {
        headers: {
          'Accept': 'application/json',
          'X-Requested-With': 'XMLHttpRequest'
        }
      });
      const ct = res.headers.get('content-type') || '';
      if (!ct.includes('application/json')) {
        const t = await res.text();
        throw new Error('Respuesta no JSON: ' + t.slice(0, 180));
      }
      return res.json();
    }

    async function loadEventos() {
      const params = new URLSearchParams();
      const tipo = qs('tipo');   if (tipo)   params.append('tipo', tipo);
      const ciudad = qs('ciudad'); if (ciudad) params.append('ciudad', ciudad);

      const termino = qs('termino');
      const url = termino
        ? `${BASE}/api/events/buscar/${encodeURIComponent(termino)}${params.toString()?`?${params}`:''}`
        : `${BASE}/api/events${params.toString()?`?${params}`:''}`;

      const js = await fetchJSON(url);
      if (!js.success) throw new Error(js.error || 'Error cargando eventos');

      const arr = Array.isArray(js.eventos) ? js.eventos : (js.data || []);
      const normalizados = arr.map(normEvento);

      document.getElementById('totalEventos').textContent = js?.paginacion?.total ?? normalizados.length;
      renderCards(normalizados);
    }

    async function load() {
      if (loading) return;
      loading = true;
      feed.innerHTML = '<p class="text-center text-gray-500">Cargando…</p>';
      try {
        await loadEventos();
      } catch (e) {
        console.error(e);
        feed.innerHTML = '<p class="text-center text-red-500">Error al cargar contenido.</p>';
        showToast(e.message, true);
      } finally {
        loading = false;
      }
    }

    // ===== Participar (con manejo de no-JSON y toast con nombre del evento) =====
    async function participar(id, btn) {
      try {
        btn.disabled = true;
        btn.textContent = 'Registrando...';

        const res = await fetch(`${BASE}/api/eventos/${encodeURIComponent(id)}/participar`, {
          method: 'POST',
          headers: {
            'Authorization': `Bearer ${token}`,
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
          }
        });

        const ct = res.headers.get('content-type') || '';
        if (!ct.includes('application/json')) {
          const t = await res.text();
          console.error('Respuesta NO JSON:\n', t.slice(0, 500));
          throw new Error(res.status === 401
            ? 'Tu sesión expiró. Inicia sesión nuevamente.'
            : `El servidor devolvió HTML (HTTP ${res.status}).`);
        }

        const js = await res.json();
        if (!res.ok || !js.success) throw new Error(js.error || 'No se pudo registrar');

        // nombre desde respuesta o del data-title del botón
        const titulo = (js?.evento?.titulo) || btn.getAttribute('data-title') || 'el evento';
        showToast(`✅ Estás participando en: <b>${titulo}</b>`);

        btn.textContent = 'Ya participas';
        btn.classList.remove('from-cyan-500','to-green-500','hover:from-cyan-600','hover:to-green-600');
        btn.classList.add('bg-gray-400','cursor-not-allowed');
        btn.disabled = true;

      } catch (err) {
        console.error(err);
        btn.disabled = false;
        btn.textContent = 'Participar';
        showToast(err.message, true);
      }
    }

    tipoContenido.addEventListener('change', e => {
      const v = e.target.value;
      document.getElementById('filtroEstadoContainer').classList.toggle('hidden', v !== 'megaeventos');
      document.getElementById('feedTitle').innerHTML =
        v === 'megaeventos'
          ? '<i class="fa-regular fa-star"></i> Mega eventos'
          : '<i class="fa-regular fa-calendar"></i> Eventos disponibles';
      load();
    });

    ['termino','tipo','ciudad','estadoMega'].forEach(id => {
      const el = document.getElementById(id);
      if (!el) return;
      let t;
      el.addEventListener('input', () => {
        clearTimeout(t);
        t = setTimeout(() => load(), 300);
      });
      el.addEventListener('change', load);
    });

    document.addEventListener('DOMContentLoaded', load);
  </script>

  <style>
    * { transition: all .2s ease-in-out; }
    .hover-card { transition: all .3s ease; }
    .hover-card:hover { transform: translateY(-2px); box-shadow: 0 10px 25px rgba(0,0,0,.1); }
    ::-webkit-scrollbar { width: 6px; }
    ::-webkit-scrollbar-track { background: #f1f5f9; }
    ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 3px; }
    ::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
  </style>
</body>
</html>
