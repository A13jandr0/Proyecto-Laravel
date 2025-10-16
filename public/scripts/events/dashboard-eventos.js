// ===============================================
// dashboard-eventos.js - Dashboard completo con gráficas
// ===============================================
(function () {
  'use strict';

  // ====== CONFIGURACIÓN ======
  const API_BASE =
    (window.API_BASE_URL ||
      document.querySelector('meta[name="api-base"]')?.content ||
      window.location.origin).replace(/\/+$/, '');

  const token = localStorage.getItem('token') || localStorage.getItem('auth_token') || '';
  
  if (!token) {
    if (typeof Swal !== 'undefined') {
      Swal.fire({
        icon: 'warning',
        title: 'Sesión requerida',
        confirmButtonText: 'Ir al login'
      }).then(() => location.href = '/');
    } else {
      alert('Debes iniciar sesión.');
      location.href = '/';
    }
    return;
  }

  // ====== ELEMENTOS DOM ======
  const $ = (id) => document.getElementById(id);
  
  const DOM = {
    cardsContainer: $('cardsContainer'),
    filtroEstado: $('filtroEstado'),
    filtroTexto: $('filtroTexto'),
    
    // KPIs
    kpiTotal: $('kpiTotal'),
    kpiPub: $('kpiPub'),
    kpiBor: $('kpiBor'),
    kpiCan: $('kpiCan'),
    
    // Progress
    progressTotal: $('progressTotal'),
    progressPub: $('progressPub'),
    progressBor: $('progressBor'),
    progressCan: $('progressCan'),
    
    // Deltas
    kpiTotalDelta: $('kpiTotalDelta'),
    kpiPubDelta: $('kpiPubDelta'),
    kpiBorDelta: $('kpiBorDelta'),
    kpiCanDelta: $('kpiCanDelta'),
  };

  // ====== VARIABLES GLOBALES ======
  let ALL = [];
  let charts = {};

  // ====== UTILIDADES ======
  const Utils = {
    async safeJson(res) {
      const ct = res.headers.get('content-type') || '';
      if (ct.includes('application/json')) return res.json();
      const text = await res.text();
      return { success: res.ok, message: text };
    },

    fmt(d) {
      if (!d) return '—';
      const x = new Date(d);
      return isNaN(x) ? '—' : x.toLocaleDateString('es-ES', {
        day: '2-digit',
        month: 'short',
        year: 'numeric'
      });
    },

    debounce(func, wait) {
      let timeout;
      return function(...args) {
        clearTimeout(timeout);
        timeout = setTimeout(() => func.apply(this, args), wait);
      };
    },
  };

  // ====== CARGA DE DATOS ======
  const DataLoader = {
    async fetchMisEventos() {
      try {
        const res = await fetch(`${API_BASE}/api/eventos/mis`, {
          headers: { 
            Authorization: `Bearer ${token}`,
            'Accept': 'application/json'
          }
        });
        const j = await Utils.safeJson(res);
        if (!res.ok || j.success === false) return [];
        const arr = Array.isArray(j.eventos) ? j.eventos : 
                    Array.isArray(j.data) ? j.data : [];
        return arr.map(e => ({ ...e, __tipo: 'Evento' }));
      } catch (err) {
        console.error('Error fetchMisEventos:', err);
        return [];
      }
    },

    async fetchMisMegas() {
      try {
        const res = await fetch(`${API_BASE}/api/mega-eventos/mis`, {
          headers: { 
            Authorization: `Bearer ${token}`,
            'Accept': 'application/json'
          }
        });
        const j = await Utils.safeJson(res);
        if (!res.ok || j.success === false) return [];
        const arr = Array.isArray(j.megas) ? j.megas : 
                    Array.isArray(j.items) ? j.items : 
                    Array.isArray(j.data) ? j.data : [];
        return arr.map(m => ({ ...m, __tipo: 'Mega' }));
      } catch (err) {
        console.error('Error fetchMisMegas:', err);
        return [];
      }
    },
  };

  // ====== ESTADÍSTICAS ======
  const Stats = {
    update() {
      const total = ALL.length;
      const publicados = ALL.filter(i => (i.estado || '').toLowerCase() === 'publicado').length;
      const borradores = ALL.filter(i => (i.estado || '').toLowerCase() === 'borrador').length;
      const cancelados = ALL.filter(i => (i.estado || '').toLowerCase() === 'cancelado').length;

      // Actualizar números
      if (DOM.kpiTotal) DOM.kpiTotal.textContent = total;
      if (DOM.kpiPub) DOM.kpiPub.textContent = publicados;
      if (DOM.kpiBor) DOM.kpiBor.textContent = borradores;
      if (DOM.kpiCan) DOM.kpiCan.textContent = cancelados;

      // Actualizar progress bars
      const maxVal = Math.max(total, 1);
      if (DOM.progressTotal) DOM.progressTotal.style.width = '100%';
      if (DOM.progressPub) DOM.progressPub.style.width = ((publicados / maxVal) * 100) + '%';
      if (DOM.progressBor) DOM.progressBor.style.width = ((borradores / maxVal) * 100) + '%';
      if (DOM.progressCan) DOM.progressCan.style.width = ((cancelados / maxVal) * 100) + '%';

      // Actualizar deltas (porcentajes)
      const pubPercent = total > 0 ? Math.round((publicados / total) * 100) : 0;
      const borPercent = total > 0 ? Math.round((borradores / total) * 100) : 0;
      const canPercent = total > 0 ? Math.round((cancelados / total) * 100) : 0;

      if (DOM.kpiPubDelta) {
        DOM.kpiPubDelta.innerHTML = `<i class="fas fa-arrow-up"></i> ${pubPercent}%`;
      }
      if (DOM.kpiBorDelta) {
        DOM.kpiBorDelta.innerHTML = `<i class="fas fa-minus"></i> ${borPercent}%`;
      }
      if (DOM.kpiCanDelta) {
        DOM.kpiCanDelta.innerHTML = `<i class="fas fa-arrow-down"></i> ${canPercent}%`;
      }
    },
  };

  // ====== GRÁFICAS ======
  const Charts = {
    crearEventosPorMes() {
      const canvas = $('chEventosMes');
      if (!canvas) return;
      const ctx = canvas.getContext('2d');

      const meses = ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'];
      const mesesCount = new Array(12).fill(0);

      ALL.forEach(e => {
        const fecha = e.fecha_inicio || e.fechaInicio || e.fecha;
        if (fecha) {
          const d = new Date(fecha);
          if (!isNaN(d)) {
            mesesCount[d.getMonth()]++;
          }
        }
      });

      if (charts.eventosMes) charts.eventosMes.destroy();

      charts.eventosMes = new Chart(ctx, {
        type: 'bar',
        data: {
          labels: meses,
          datasets: [{
            label: 'Eventos',
            data: mesesCount,
            backgroundColor: '#007bff',
            borderColor: '#0056b3',
            borderWidth: 1
          }]
        },
        options: {
          maintainAspectRatio: false,
          responsive: true,
          scales: {
            y: {
              beginAtZero: true,
              ticks: { stepSize: 1 }
            }
          },
          plugins: {
            legend: { display: false }
          }
        }
      });
    },

    crearDistribucionTipos() {
      const canvas = $('chTipos');
      if (!canvas) return;
      const ctx = canvas.getContext('2d');

      const tipos = {};
      ALL.forEach(e => {
        const tipo = e.tipo_evento || e.tipo || 'Sin tipo';
        tipos[tipo] = (tipos[tipo] || 0) + 1;
      });

      const labels = Object.keys(tipos);
      const data = Object.values(tipos);

      if (charts.tipos) charts.tipos.destroy();

      charts.tipos = new Chart(ctx, {
        type: 'doughnut',
        data: {
          labels: labels,
          datasets: [{
            data: data,
            backgroundColor: ['#007bff', '#28a745', '#ffc107', '#dc3545', '#17a2b8', '#6c757d'],
          }]
        },
        options: {
          maintainAspectRatio: false,
          responsive: true,
          plugins: {
            legend: { position: 'bottom' }
          }
        }
      });
    },

    crearDistribucionEstados() {
      const canvas = $('chEstados');
      if (!canvas) return;
      const ctx = canvas.getContext('2d');

      const estados = {
        'publicado': 0,
        'borrador': 0,
        'cancelado': 0
      };

      ALL.forEach(e => {
        const est = (e.estado || 'borrador').toLowerCase();
        if (estados.hasOwnProperty(est)) {
          estados[est]++;
        }
      });

      if (charts.estados) charts.estados.destroy();

      charts.estados = new Chart(ctx, {
        type: 'pie',
        data: {
          labels: ['Publicado', 'Borrador', 'Cancelado'],
          datasets: [{
            data: [estados.publicado, estados.borrador, estados.cancelado],
            backgroundColor: ['#28a745', '#ffc107', '#dc3545'],
          }]
        },
        options: {
          maintainAspectRatio: false,
          responsive: true,
          plugins: {
            legend: { position: 'bottom' }
          }
        }
      });
    },

    crearTopCiudades() {
      const canvas = $('chCiudades');
      if (!canvas) return;
      const ctx = canvas.getContext('2d');

      const ciudades = {};
      ALL.forEach(e => {
        const ciudad = e.ubicacion?.ciudad || e.ciudad || 'Sin ciudad';
        ciudades[ciudad] = (ciudades[ciudad] || 0) + 1;
      });

      const sorted = Object.entries(ciudades)
        .sort((a, b) => b[1] - a[1])
        .slice(0, 5);

      const labels = sorted.map(s => s[0]);
      const data = sorted.map(s => s[1]);

      if (charts.ciudades) charts.ciudades.destroy();

      charts.ciudades = new Chart(ctx, {
        type: 'horizontalBar',
        data: {
          labels: labels,
          datasets: [{
            label: 'Eventos',
            data: data,
            backgroundColor: '#17a2b8',
          }]
        },
        options: {
          maintainAspectRatio: false,
          responsive: true,
          scales: {
            x: { beginAtZero: true, ticks: { stepSize: 1 } }
          },
          plugins: {
            legend: { display: false }
          }
        }
      });
    },

    crearCapacidadPorMes() {
      const canvas = $('chCapacidadMes');
      if (!canvas) return;
      const ctx = canvas.getContext('2d');

      const meses = ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'];
      const capacidadMes = new Array(12).fill(0);

      ALL.forEach(e => {
        const fecha = e.fecha_inicio || e.fechaInicio || e.fecha;
        const capacidad = e.capacidad_max || e.capacidad || 0;
        if (fecha) {
          const d = new Date(fecha);
          if (!isNaN(d)) {
            capacidadMes[d.getMonth()] += capacidad;
          }
        }
      });

      if (charts.capacidadMes) charts.capacidadMes.destroy();

      charts.capacidadMes = new Chart(ctx, {
        type: 'line',
        data: {
          labels: meses,
          datasets: [{
            label: 'Capacidad',
            data: capacidadMes,
            borderColor: '#dc3545',
            backgroundColor: 'rgba(220, 53, 69, 0.1)',
            tension: 0.4,
            fill: true
          }]
        },
        options: {
          maintainAspectRatio: false,
          responsive: true,
          scales: {
            y: { beginAtZero: true }
          },
          plugins: {
            legend: { display: false }
          }
        }
      });
    },

    crearOcupacion() {
      const canvas = $('chOcupacion');
      if (!canvas) return;
      const ctx = canvas.getContext('2d');

      const ocupacion = ALL.map(e => {
        const voluntarios = e.voluntarios_count || e.voluntarios?.length || 0;
        const capacidad = e.capacidad_max || e.capacidad || 1;
        const porcentaje = (voluntarios / capacidad) * 100;
        return {
          titulo: e.titulo || 'Sin título',
          porcentaje: Math.min(porcentaje, 100)
        };
      })
      .sort((a, b) => b.porcentaje - a.porcentaje)
      .slice(0, 10);

      const labels = ocupacion.map(o => o.titulo.substring(0, 20));
      const data = ocupacion.map(o => o.porcentaje.toFixed(1));

      if (charts.ocupacion) charts.ocupacion.destroy();

      charts.ocupacion = new Chart(ctx, {
        type: 'horizontalBar',
        data: {
          labels: labels,
          datasets: [{
            label: 'Ocupación %',
            data: data,
            backgroundColor: '#6c757d',
          }]
        },
        options: {
          maintainAspectRatio: false,
          responsive: true,
          scales: {
            x: { beginAtZero: true, max: 100 }
          },
          plugins: {
            legend: { display: false }
          }
        }
      });
    },

    crear() {
      if (typeof Chart === 'undefined') {
        console.error('Chart.js no está cargado');
        return;
      }
      
      this.crearEventosPorMes();
      this.crearDistribucionTipos();
      this.crearDistribucionEstados();
      this.crearTopCiudades();
      this.crearCapacidadPorMes();
      this.crearOcupacion();
    },
  };

  // ====== RENDERIZADO DE CARDS ======
  const Render = {
    card(item) {
      const estado = (item.estado || 'borrador').toLowerCase();
      const badgeClass = {
        'publicado': 'badge-success',
        'borrador': 'badge-warning',
        'cancelado': 'badge-danger'
      }[estado] || 'badge-secondary';

      const detailUrl = item.__tipo === 'Mega' 
        ? `/mega-eventos/detalle?id=${encodeURIComponent(item.id || item._id)}`
        : `/eventos/detalle?id=${encodeURIComponent(item.id || item._id)}`;

      const imagen = item.imagen_url || 
                     item.imagenes?.[0] || 
                     item.imagenPrincipal?.url || 
                     '/adminlte/dist/img/photo1.png';

      return `
        <div class="col-lg-3 col-md-4 col-sm-6">
          <div class="card event-card">
            <img src="${imagen}" 
                 class="card-img-top" 
                 alt="${item.titulo || 'Evento'}"
                 style="height: 140px; object-fit: cover;"
                 onerror="this.src='/adminlte/dist/img/photo1.png'">
            <div class="card-body">
              <span class="badge ${badgeClass} mb-2">${item.__tipo}</span>
              <h5 class="card-title" style="font-size: 1rem; font-weight: 700;">
                ${item.titulo || '(sin título)'}
              </h5>
              <p class="card-text text-muted" style="font-size: 0.85rem;">
                <i class="far fa-calendar mr-1"></i>
                ${Utils.fmt(item.fecha_inicio || item.fecha)}
              </p>
              <div class="d-flex justify-content-between align-items-center mt-2">
                <span class="badge badge-${badgeClass.replace('badge-', '')} badge-pill">
                  ${estado}
                </span>
                <a href="${detailUrl}" class="btn btn-sm btn-primary">
                  <i class="fas fa-eye mr-1"></i> Ver
                </a>
              </div>
            </div>
          </div>
        </div>
      `;
    },

    cards(items) {
      if (!DOM.cardsContainer) return;

      if (items.length === 0) {
        DOM.cardsContainer.innerHTML = `
          <div class="col-12">
            <div class="callout callout-info">
              <h5><i class="fas fa-info-circle mr-2"></i> Sin resultados</h5>
              <p>No se encontraron eventos con los filtros seleccionados.</p>
            </div>
          </div>
        `;
        return;
      }

      DOM.cardsContainer.innerHTML = items.map(item => this.card(item)).join('');
    },

    apply() {
      const est = (DOM.filtroEstado?.value || 'todos').toLowerCase();
      const q = (DOM.filtroTexto?.value || '').trim().toLowerCase();

      const filtered = ALL.filter(it => {
        const okEst = est === 'todos' || (it.estado || '').toLowerCase() === est;
        const okQ = !q || 
          (it.titulo || '').toLowerCase().includes(q) ||
          (it.ubicacion?.ciudad || '').toLowerCase().includes(q) ||
          (it.tipo_evento || '').toLowerCase().includes(q);
        return okEst && okQ;
      });

      this.cards(filtered);
    },
  };

  // ====== FILTROS ======
  const Filters = {
    init() {
      if (DOM.filtroEstado) {
        DOM.filtroEstado.addEventListener('change', () => Render.apply());
      }
      if (DOM.filtroTexto) {
        DOM.filtroTexto.addEventListener('input', Utils.debounce(() => Render.apply(), 300));
      }
    },
  };

  // ====== INICIALIZACIÓN ======
  const App = {
    async init() {
      if (DOM.cardsContainer) {
        DOM.cardsContainer.innerHTML = `
          <div class="col-12 text-center py-5">
            <div class="spinner-border text-primary" role="status">
              <span class="sr-only">Cargando...</span>
            </div>
            <p class="text-muted mt-2">Cargando eventos...</p>
          </div>
        `;
      }

      // Cargar datos
      const [eventos, megas] = await Promise.all([
        DataLoader.fetchMisEventos(),
        DataLoader.fetchMisMegas()
      ]);

      ALL = [...eventos, ...megas];

      // Actualizar estadísticas
      Stats.update();

      // Crear gráficas
      Charts.crear();

      // Renderizar cards
      Render.apply();

      // Inicializar filtros
      Filters.init();

      // Mensaje de éxito
      if (typeof toastr !== 'undefined' && ALL.length > 0) {
        toastr.success(`${ALL.length} eventos cargados correctamente`);
      }
    },

    start() {
      if (typeof Chart !== 'undefined') {
        this.init();
      } else {
        document.addEventListener('DOMContentLoaded', () => this.init());
      }
    },
  };

  // ====== INICIAR APLICACIÓN ======
  App.start();
})();