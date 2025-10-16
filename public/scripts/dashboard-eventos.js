// public/scripts/dashboard-eventos.js
(function () {
  'use strict';

  // ====== Config/API ======
  const BASE  = (window.API_BASE_URL || window.location.origin).replace(/\/+$/, '');
  const token = localStorage.getItem('token') || '';
  if (!token) { alert('Debes iniciar sesión.'); location.href = '/'; return; }

  if (typeof Chart === 'undefined') {
    console.error('Chart.js no está cargado. Asegúrate de incluirlo en el Blade.');
    return;
  }

  const $  = (sel) => document.querySelector(sel);

  // KPI elems
  const kpi = {
    total: $('#kpiTotal'), pub: $('#kpiPub'), bor: $('#kpiBor'), can: $('#kpiCan'),
    dTotal: $('#kpiTotalDelta'), dPub: $('#kpiPubDelta'), dBor: $('#kpiBorDelta'), dCan: $('#kpiCanDelta')
  };
  const spark = { total: $('#sparkTotal'), pub: $('#sparkPub'), bor: $('#sparkBor'), can: $('#sparkCan') };

  // Filtros
  const filtroEstado = $('#filtroEstado');
  const filtroTexto  = $('#filtroTexto');

  // Tarjetas
  const cardsContainer  = $('#cardsContainer');
  const loader          = $('#loader');

  // Charts canvas
  const cvMes        = $('#chEventosMes');
  const cvTipos      = $('#chTipos');
  const cvEstados    = $('#chEstados');
  const cvCiudades   = $('#chCiudades');
  const cvCapMes     = $('#chCapacidadMes');
  const cvOcupacion  = $('#chOcupacion');

  let ALL = [];
  let VIEW = [];

  // ===== Chart.js plugin sombra =====
  const shadowPlugin = {
    id: 'shadow',
    beforeDraw: (c, _args, opts) => {
      const {shadowColor='rgba(2,6,23,.15)', shadowBlur=10} = opts||{};
      const ctx = c.ctx; ctx.save(); ctx.shadowColor = shadowColor; ctx.shadowBlur = shadowBlur;
    },
    afterDraw: (c) => c.ctx.restore()
  };
  Chart.register(shadowPlugin);

  // ===== Helpers =====
  const fmtDate = (d) => { try { return d ? new Date(d).toLocaleString() : '—'; } catch { return d || '—'; } };
  const monthKey = (iso) => { if(!iso) return ''; const d=new Date(iso); if(isNaN(d)) return ''; return `${d.getFullYear()}-${String(d.getMonth()+1).padStart(2,'0')}`; };
  const last12Months = () => { const a=[]; const d=new Date(); d.setDate(1); for(let i=11;i>=0;i--){const dd=new Date(d.getFullYear(),d.getMonth()-i,1); a.push(`${dd.getFullYear()}-${String(dd.getMonth()+1).padStart(2,'0')}`);} return a; };
  const pctDelta = (cur, prev) => (prev>0 ? ((cur-prev)/prev)*100 : (cur>0 ? 100 : 0));

  const estadoBadge = (estado) => {
    const e = (estado || '').toLowerCase();
    if (e === 'publicado') return `<span class="badge b-pub"><i class="fa-solid fa-circle-check"></i> Publicado</span>`;
    if (e === 'cancelado') return `<span class="badge b-can"><i class="fa-solid fa-circle-xmark"></i> Cancelado</span>`;
    return `<span class="badge b-bor"><i class="fa-solid fa-pen-to-square"></i> Borrador</span>`;
  };
  const tipoChip = (t) => `<span class="badge" style="background:#eef2ff;color:#3730a3"><i class="fa-solid fa-shapes"></i> ${t || 'Evento'}</span>`;

  // Tarjeta (envolvemos con col-* para Bootstrap)
  const card = (e) => {
    const imgs  = Array.isArray(e.imagenes) ? e.imagenes : [];
    const cover = (e.imagenPrincipal && e.imagenPrincipal.url) || imgs[0] || null;
    return `
      <div class="col-sm-6 col-lg-4 col-xl-3 d-flex mb-3">
        <article class="event-card">
          ${cover ? `<img class="event-cover" src="${cover}" alt="cover" onerror="this.style.display='none'">`
                  : `<div class="event-cover d-grid text-muted" style="place-content:center">Sin imagen</div>`}
          <div class="event-body">
            <h3 class="event-title">${e.titulo || '(Sin título)'}</h3>
            <div class="mt-2 d-flex flex-wrap align-items-center" style="gap:.35rem">
              ${tipoChip(e.tipo_evento)} ${estadoBadge(e.estado)}
            </div>
            <p class="event-meta mt-2"><i class="far fa-calendar-alt mr-1"></i> ${fmtDate(e.fecha_inicio)}</p>
            <p class="event-meta"><i class="fas fa-location-dot mr-1"></i> ${e.locacion || '—'}</p>
            <div class="event-actions d-flex justify-content-between mt-2">
              <a class="btn btn-ghost" href="/eventos/detalle?id=${e.id}"><i class="far fa-eye"></i> Ver</a>
              <a class="btn btn-primary" href="/eventos/editar?id=${e.id}"><i class="far fa-edit"></i> Editar</a>
            </div>
          </div>
        </article>
      </div>`;
  };

  // ====== Gráficas ======
  let C = {}; // refs Chart.js

  const baseOpts = {
    responsive:true, maintainAspectRatio:false, animation:{ duration:600, easing:'easeOutQuart' },
    plugins:{
      legend:{ display:false },
      tooltip:{
        backgroundColor:'#111827', titleColor:'#fff', bodyColor:'#e5e7eb', padding:10,
        displayColors:false, borderColor:'#374151', borderWidth:1
      },
      shadow:{ shadowBlur:12, shadowColor:'rgba(2,6,23,.12)' }
    },
    scales:{
      x:{ grid:{ display:false }, ticks:{ color:'#6b7280', maxRotation:0, autoSkip:true } },
      y:{ grid:{ color:'rgba(107,114,128,.15)' }, ticks:{ color:'#6b7280', precision:0 }, beginAtZero:true }
    }
  };

  const line = (ctx, labels, data, gradStops=[[0,'#4f46e5'],[1,'#06b6d4']], area=false) => {
    const g = ctx.getContext('2d').createLinearGradient(0,0,0,180);
    gradStops.forEach(([s,c]) => g.addColorStop(s,c));
    let bg = undefined;
    if(area){
      const g2 = ctx.getContext('2d').createLinearGradient(0,0,0,180);
      g2.addColorStop(0,'rgba(79,70,229,.25)');
      g2.addColorStop(1,'rgba(6,182,212,.05)');
      bg = g2;
    }
    return new Chart(ctx, {
      type:'line',
      data:{ labels, datasets:[{ data, borderColor:g, backgroundColor:bg, fill:!!area, borderWidth:2.5, tension:.35, pointRadius:0 }]},
      options: baseOpts
    });
  };

  const bar = (ctx, labels, data, horizontal=false, color='#10b981') => new Chart(ctx, {
    type:'bar',
    data:{ labels, datasets:[{ data, borderRadius:8, backgroundColor:color }] },
    options:{ ...baseOpts, indexAxis: horizontal?'y':'x' }
  });

  const doughnut = (ctx, labels, data) => new Chart(ctx, {
    type:'doughnut',
    data:{ labels, datasets:[{ data, borderWidth:2, hoverOffset:4, backgroundColor:['#10b981','#f59e0b','#ef4444'] }] },
    options:{ ...baseOpts, plugins:{ ...baseOpts.plugins, legend:{ display:true, position:'bottom' } } }
  });

  const sparkline = (cv, data, color='#10b981') => {
    return new Chart(cv, {
      type:'line',
      data:{ labels: data.map((_,i)=>i+1), datasets:[{ data, borderColor:color, backgroundColor:'transparent', tension:.35, pointRadius:0, borderWidth:2 }] },
      options:{
        responsive:true, maintainAspectRatio:false, scales:{ x:{display:false}, y:{display:false} },
        plugins:{ legend:{display:false}, tooltip:{enabled:false} }
      }
    });
  };

  const buildCharts = (list) => {
    const months = last12Months();

    // Eventos por mes
    const byMonth = months.map(m => list.filter(e => monthKey(e.fecha_inicio) === m).length);
    C.mes?.destroy(); C.mes = line(cvMes, months, byMonth, [[0,'#22d3ee'],[1,'#4f46e5']], true);

    // Tipos
    const tiposMap = {}; list.forEach(e => { const t=(e.tipo_evento||'Otro'); tiposMap[t]=(tiposMap[t]||0)+1; });
    const tiposArr = Object.entries(tiposMap).sort((a,b)=>b[1]-a[1]).slice(0,8);
    C.tipos?.destroy(); C.tipos = bar(cvTipos, tiposArr.map(x=>x[0]), tiposArr.map(x=>x[1]), false, '#06b6d4');

    // Estados
    const est = { publicado:0, borrador:0, cancelado:0 };
    list.forEach(e => { const k=(e.estado||'').toLowerCase(); if(est[k]!=null) est[k]++; });
    C.estados?.destroy(); C.estados = doughnut(cvEstados, ['Publicado','Borrador','Cancelado'], [est.publicado, est.borrador, est.cancelado]);

    // Top ciudades
    const city = {}; list.forEach(e => { const c=(e.locacion||'—').trim()||'—'; city[c]=(city[c]||0)+1; });
    const topCity = Object.entries(city).sort((a,b)=>b[1]-a[1]).slice(0,8);
    C.cities?.destroy(); C.cities = bar(cvCiudades, topCity.map(x=>x[0]), topCity.map(x=>x[1]), true, '#4f46e5');

    // Capacidad por mes
    const capByMonth = months.map(m =>
      list.filter(e => monthKey(e.fecha_inicio)===m)
          .reduce((sum,e)=> sum + (Number(e.capacidad_max||0)||0), 0)
    );
    C.cap?.destroy(); C.cap = line(cvCapMes, months, capByMonth, [[0,'#10b981'],[1,'#22d3ee']], true);

    // Ocupación por evento (Top 10)
    const conCap = list
      .map(e => {
        const cap = Number(e.capacidad_max || 0);
        const ins = Number(e.voluntarios_count || e.participantes || e.inscritos || 0);
        const pct = cap>0 ? Math.round((ins/cap)*100) : 0;
        return { titulo: e.titulo || 'Evento', pct };
      })
      .filter(x => x.pct>0)
      .sort((a,b)=>b.pct-a.pct)
      .slice(0,10);
    C.occ?.destroy(); C.occ = bar(cvOcupacion, conCap.map(x=>x.titulo.slice(0,18)+(x.titulo.length>18?'…':'')), conCap.map(x=>x.pct), false, '#f59e0b');
  };

  // ===== KPIs & Sparklines =====
  let SP = {};
  const paintKPIs = (list) => {
    const months = last12Months();
    const series = months.map(m => list.filter(e => monthKey(e.fecha_inicio)===m));

    const cur = series.at(-1).length, prev = series.at(-2).length;
    const d    = pctDelta(cur, prev);

    const curPub = series.at(-1).filter(e=> (e.estado||'').toLowerCase()==='publicado').length;
    const prevPub= series.at(-2).filter(e=> (e.estado||'').toLowerCase()==='publicado').length;
    const dPub = pctDelta(curPub, prevPub);

    const curBor = series.at(-1).filter(e=> (e.estado||'').toLowerCase()==='borrador').length;
    const prevBor= series.at(-2).filter(e=> (e.estado||'').toLowerCase()==='borrador').length;
    const dBor = pctDelta(curBor, prevBor);

    const curCan = series.at(-1).filter(e=> (e.estado||'').toLowerCase()==='cancelado').length;
    const prevCan= series.at(-2).filter(e=> (e.estado||'').toLowerCase()==='cancelado').length;
    const dCan = pctDelta(curCan, prevCan);

    // valores
    kpi.total.textContent = String(list.length);
    kpi.pub.textContent   = String(list.filter(e=> (e.estado||'').toLowerCase()==='publicado').length);
    kpi.bor.textContent   = String(list.filter(e=> (e.estado||'').toLowerCase()==='borrador').length);
    kpi.can.textContent   = String(list.filter(e=> (e.estado||'').toLowerCase()==='cancelado').length);

    // deltas (usar d-none en AdminLTE/Bootstrap)
    const setDelta = (el, val, invert=false) => {
      if (!el) return;
      const span = el.querySelector('span:last-child');
      const up = invert ? val<0 : val>=0;
      el.classList.toggle('up', up);
      el.classList.toggle('down', !up);
      span.textContent = `${up?'+':''}${val.toFixed(1)}%`;
      el.classList.remove('d-none');
    };
    setDelta(kpi.dTotal, d);
    setDelta(kpi.dPub,   dPub);
    setDelta(kpi.dBor,   dBor, true); // borradores: bajar es positivo
    setDelta(kpi.dCan,   dCan, true); // cancelados: bajar es positivo

    // sparklines (totales por mes)
    const sparkTotalData = series.map(s => s.length);
    const sparkPubData = series.map(s => s.filter(e=> (e.estado||'').toLowerCase()==='publicado').length);
    const sparkBorData = series.map(s => s.filter(e=> (e.estado||'').toLowerCase()==='borrador').length);
    const sparkCanData = series.map(s => s.filter(e=> (e.estado||'').toLowerCase()==='cancelado').length);

    SP.total?.destroy(); SP.total = sparkline(spark.total, sparkTotalData, '#22d3ee');
    SP.pub?.destroy();   SP.pub   = sparkline(spark.pub,   sparkPubData,   '#10b981');
    SP.bor?.destroy();   SP.bor   = sparkline(spark.bor,   sparkBorData,   '#f59e0b');
    SP.can?.destroy();   SP.can   = sparkline(spark.can,   sparkCanData,   '#ef4444');
  };

  // ===== Filtros + tarjetas =====
  const applyFilters = () => {
    const estado = (filtroEstado?.value || 'todos').toLowerCase();
    const text   = (filtroTexto?.value || '').trim().toLowerCase();

    VIEW = ALL.filter(e => {
      const okE = (estado === 'todos') ? true : (String(e.estado || '').toLowerCase() === estado);
      const okT = !text ? true : [e.titulo, e.tipo_evento, e.locacion]
        .map(v => (v || '').toLowerCase()).some(v => v.includes(text));
      return okE && okT;
    });

    paintKPIs(VIEW);
    buildCharts(VIEW);

    cardsContainer.innerHTML = VIEW.length
      ? VIEW.map(card).join('')
      : `<div class="col-12 text-center text-muted py-4">Sin resultados</div>`;
  };

  // ===== Data load =====
  async function loadAll() {
    try {
      const res = await fetch(`${BASE}/api/eventos`, {
        headers: { Authorization: `Bearer ${token}`, Accept: 'application/json' }
      });
      if (!res.ok) throw new Error(`Error ${res.status}`);
      const json = await res.json();
      ALL = Array.isArray(json.eventos) ? json.eventos : (Array.isArray(json.data) ? json.data : []);
      loader?.remove();
      applyFilters();
    } catch (err) {
      console.error(err);
      cardsContainer.innerHTML = `<div class="col-12 text-center text-danger py-4">No se pudieron cargar los eventos.</div>`;
    }
  }

  // Eventos UI (debounce búsqueda)
  document.addEventListener('input', (e) => {
    if (e.target === filtroTexto) { clearTimeout(window.__deb__); window.__deb__ = setTimeout(applyFilters, 200); }
  });
  filtroEstado?.addEventListener('change', applyFilters);

  // init
  loadAll();
})();
