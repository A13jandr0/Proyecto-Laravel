(function () {
  'use strict';

  const API_BASE =
    (window.API_BASE_URL ||
      document.querySelector('meta[name="api-base"]')?.content ||
      window.location.origin).replace(/\/+$/, '');

  const token = localStorage.getItem('token') || '';
  if (!token) {
    alert('Debes iniciar sesión.');
    location.href = '/';
    return;
  }

  const $ = (id) => document.getElementById(id);
  const rows = $('rows');
  const filtroEstado = $('filtroEstado');
  const filtroTexto  = $('filtroTexto');

  const statEventos     = $('statEventos');
  const statMegas       = $('statMegas');
  const statPublicados  = $('statPublicados');
  const statBorradores  = $('statBorradores');

  async function safeJson(res){
    const ct = res.headers.get('content-type') || '';
    if (ct.includes('application/json')) return res.json();
    return { success: res.ok, message: await res.text() };
  }

  async function fetchMisEventos(){
    try{
      const res = await fetch(`${API_BASE}/api/eventos/mis`, {
        headers: { Authorization: `Bearer ${token}` }
      });
      const j = await safeJson(res);
      if (!res.ok || j.success === false) return [];
      return Array.isArray(j.eventos) ? j.eventos : [];
    }catch{ return []; }
  }

  async function fetchMisMegas(){
    try{
      const res = await fetch(`${API_BASE}/api/mega-eventos/mis`, {
        headers: { Authorization: `Bearer ${token}` }
      });
      const j = await safeJson(res);
      if (!res.ok || j.success === false) return [];
      return Array.isArray(j.megas) ? j.megas : (Array.isArray(j.items) ? j.items : []);
    }catch{ return []; }
  }

  function fmt(d){
    if (!d) return '—';
    const x = new Date(d);
    return isNaN(x) ? '—' : x.toLocaleString();
  }

  let ALL = [];
  function render(){
    const est = (filtroEstado?.value || 'todos').toLowerCase();
    const q   = (filtroTexto?.value || '').trim().toLowerCase();

    const filtered = ALL.filter(it=>{
      const okEst = est === 'todos' || (it.estado || '').toLowerCase() === est;
      const okQ   = !q || (it.titulo || '').toLowerCase().includes(q);
      return okEst && okQ;
    });

    if (!filtered.length){
      rows.innerHTML = `<tr><td colspan="5" class="px-4 py-6 text-center text-gray-500">Sin resultados</td></tr>`;
      return;
    }

    rows.innerHTML = filtered.map(it => `
      <tr class="hover:bg-gray-50">
        <td class="px-4 py-3">${it.__tipo}</td>
        <td class="px-4 py-3 font-medium text-gray-900">${it.titulo || '(sin título)'}</td>
        <td class="px-4 py-3">
          <span class="inline-block px-2 py-0.5 rounded-full text-xs border ${
            it.estado==='publicado' ? 'bg-emerald-50 text-emerald-700 border-emerald-200' :
            it.estado==='borrador'  ? 'bg-gray-50 text-gray-700 border-gray-200' :
                                       'bg-rose-50 text-rose-700 border-rose-200'
          }">${it.estado || '—'}</span>
        </td>
        <td class="px-4 py-3">${fmt(it.fecha_inicio)}</td>
        <td class="px-4 py-3 text-right">
          <a href="/eventos/detalle?id=${encodeURIComponent(it.id)}"
             class="text-indigo-600 hover:text-indigo-800 font-semibold">Ver</a>
        </td>
      </tr>
    `).join('');
  }

  filtroEstado?.addEventListener('change', render);
  filtroTexto?.addEventListener('input', render);

  (async function init(){
    rows.innerHTML = `<tr><td colspan="5" class="px-4 py-6 text-center text-gray-500">Cargando…</td></tr>`;

    const [evs, megs] = await Promise.all([fetchMisEventos(), fetchMisMegas()]);
    const evsMap  = evs.map(e => ({...e, __tipo:'Evento'}));
    const megsMap = megs.map(m => ({...m, __tipo:'Mega'}));
    ALL = [...evsMap, ...megsMap];

    // Stats
    statEventos.textContent    = evsMap.length;
    statMegas.textContent      = megsMap.length;
    statPublicados.textContent = ALL.filter(i => (i.estado||'').toLowerCase()==='publicado').length;
    statBorradores.textContent = ALL.filter(i => (i.estado||'').toLowerCase()==='borrador').length;

    render();
  })();

})();
