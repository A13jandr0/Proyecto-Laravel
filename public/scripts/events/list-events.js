// ========================================
// LIST EVENTS - Listar y Gestionar Eventos
// ========================================

(function() {
  'use strict';

  const token = localStorage.getItem('token');
  if (!token) {
    console.warn('No hay token, mostrando eventos públicos');
  }

  const eventosContainer = document.getElementById('eventosContainer');
  if (!eventosContainer) return;

  // ========================================
  // CARGAR EVENTOS
  // ========================================
  async function cargarEventos() {
    try {
      mostrarCargando();

      const base = (window.API_BASE_URL || '').replace(/\/+$/, '');
      const url = base ? `${base}/api/eventos` : '/api/eventos';

      const headers = {
        'Accept': 'application/json'
      };

      if (token) {
        headers['Authorization'] = `Bearer ${token}`;
      }

      const response = await fetch(url, { headers });

      const contentType = response.headers.get('content-type');
      if (!contentType || !contentType.includes('application/json')) {
        throw new Error('El servidor no devolvió JSON');
      }

      const data = await response.json();

      if (!data.success) {
        throw new Error(data.error || 'Error al cargar eventos');
      }

      if (!data.eventos || data.eventos.length === 0) {
        mostrarSinEventos();
        return;
      }

      renderEventos(data.eventos);

    } catch (error) {
      console.error('Error:', error);
      mostrarError(error.message);
    }
  }

  // ========================================
  // RENDERIZAR EVENTOS
  // ========================================
  function renderEventos(eventos) {
    eventosContainer.innerHTML = eventos.map(evento => {
      const fecha = new Date(evento.fecha_inicio);
      const fechaFormato = fecha.toLocaleDateString('es-ES', {
        day: '2-digit',
        month: 'short',
        year: 'numeric'
      });

      const imagen = evento.imagenes && evento.imagenes[0] 
        ? evento.imagenes[0] 
        : '/assets/img/default-event.jpg';

      const estadoBadge = getEstadoBadge(evento.estado);
      const tipoBadge = getTipoBadge(evento.tipo_evento);

      return `
        <div class="card overflow-hidden hover:shadow-lg transition-shadow">
          <div class="relative h-48 bg-gray-200">
            <img src="${imagen}" alt="${evento.titulo}" class="w-full h-full object-cover">
            <div class="absolute top-3 right-3 flex gap-2">
              ${estadoBadge}
              ${tipoBadge}
            </div>
          </div>
          
          <div class="p-5">
            <h3 class="text-lg font-semibold text-gray-900 mb-2 line-clamp-2">${evento.titulo}</h3>
            
            <div class="space-y-2 text-sm text-gray-600 mb-4">
              <div class="flex items-center gap-2">
                <i class="fa-regular fa-calendar text-indigo-500"></i>
                <span>${fechaFormato}</span>
              </div>
              <div class="flex items-center gap-2">
                <i class="fa-solid fa-location-dot text-indigo-500"></i>
                <span class="line-clamp-1">${evento.locacion || 'Ubicación por definir'}</span>
              </div>
              ${evento.capacidad_max ? `
                <div class="flex items-center gap-2">
                  <i class="fa-solid fa-users text-indigo-500"></i>
                  <span>Capacidad: ${evento.capacidad_max} personas</span>
                </div>
              ` : ''}
            </div>

            ${token ? renderBotonesGestion(evento.id) : renderBotonVerMas(evento.id)}
          </div>
        </div>
      `;
    }).join('');

    // Agregar event listeners
    if (token) {
      agregarEventListeners();
    }
  }

  function getEstadoBadge(estado) {
    const badges = {
      'publicado': '<span class="px-2 py-1 text-xs font-medium bg-green-100 text-green-700 rounded-full">Publicado</span>',
      'borrador': '<span class="px-2 py-1 text-xs font-medium bg-yellow-100 text-yellow-700 rounded-full">Borrador</span>',
      'cancelado': '<span class="px-2 py-1 text-xs font-medium bg-red-100 text-red-700 rounded-full">Cancelado</span>'
    };
    return badges[estado] || '';
  }

  function getTipoBadge(tipo) {
    const badges = {
      'conferencia': '<span class="px-2 py-1 text-xs font-medium bg-blue-100 text-blue-700 rounded-full">Conferencia</span>',
      'taller': '<span class="px-2 py-1 text-xs font-medium bg-purple-100 text-purple-700 rounded-full">Taller</span>',
      'seminario': '<span class="px-2 py-1 text-xs font-medium bg-pink-100 text-pink-700 rounded-full">Seminario</span>',
      'capacitacion': '<span class="px-2 py-1 text-xs font-medium bg-cyan-100 text-cyan-700 rounded-full">Capacitación</span>',
      'voluntariado': '<span class="px-2 py-1 text-xs font-medium bg-emerald-100 text-emerald-700 rounded-full">Voluntariado</span>',
      'cultural': '<span class="px-2 py-1 text-xs font-medium bg-orange-100 text-orange-700 rounded-full">Cultural</span>',
      'deportivo': '<span class="px-2 py-1 text-xs font-medium bg-red-100 text-red-700 rounded-full">Deportivo</span>',
      'otro': '<span class="px-2 py-1 text-xs font-medium bg-gray-100 text-gray-700 rounded-full">Otro</span>'
    };
    return badges[tipo] || '';
  }

  function renderBotonesGestion(eventoId) {
    return `
      <div class="flex gap-2 pt-3 border-t border-gray-200">
        <a href="/event/detalle-evento?id=${eventoId}" 
           class="flex-1 px-3 py-2 text-sm text-center bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition">
          <i class="fa-solid fa-eye mr-1"></i> Ver
        </a>
        <a href="/event/edit-event?id=${eventoId}" 
           class="flex-1 px-3 py-2 text-sm text-center bg-indigo-100 text-indigo-700 rounded-lg hover:bg-indigo-200 transition">
          <i class="fa-solid fa-pen mr-1"></i> Editar
        </a>
        <button type="button" data-evento-id="${eventoId}" class="btn-eliminar flex-1 px-3 py-2 text-sm bg-red-100 text-red-700 rounded-lg hover:bg-red-200 transition">
          <i class="fa-solid fa-trash mr-1"></i> Eliminar
        </button>
      </div>
    `;
  }

  function renderBotonVerMas(eventoId) {
    return `
      <div class="pt-3 border-t border-gray-200">
        <a href="/event/detalle-evento?id=${eventoId}" 
           class="block w-full px-4 py-2 text-sm text-center bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">
          Ver detalles del evento
        </a>
      </div>
    `;
  }

  // ========================================
  // ELIMINAR EVENTO
  // ========================================
  function agregarEventListeners() {
    const botonesEliminar = document.querySelectorAll('.btn-eliminar');
    
    botonesEliminar.forEach(boton => {
      boton.addEventListener('click', async function() {
        const eventoId = this.getAttribute('data-evento-id');
        
        if (!confirm('¿Estás seguro de que deseas eliminar este evento? Esta acción no se puede deshacer.')) {
          return;
        }

        try {
          this.disabled = true;
          this.innerHTML = '<i class="fa-solid fa-spinner fa-spin mr-1"></i> Eliminando...';

          const base = (window.API_BASE_URL || '').replace(/\/+$/, '');
          const url = base ? `${base}/api/eventos/${eventoId}` : `/api/eventos/${eventoId}`;

          const response = await fetch(url, {
            method: 'DELETE',
            headers: {
              'Authorization': `Bearer ${token}`,
              'Accept': 'application/json'
            }
          });

          const data = await response.json();

          if (!response.ok || !data.success) {
            throw new Error(data.error || 'Error al eliminar evento');
          }

          // Mostrar mensaje de éxito
          mostrarMensaje('Evento eliminado exitosamente', 'success');

          // Recargar lista después de 1 segundo
          setTimeout(() => {
            cargarEventos();
          }, 1000);

        } catch (error) {
          console.error('Error:', error);
          mostrarMensaje('Error al eliminar: ' + error.message, 'error');
          this.disabled = false;
          this.innerHTML = '<i class="fa-solid fa-trash mr-1"></i> Eliminar';
        }
      });
    });
  }

  // ========================================
  // ESTADOS DE UI
  // ========================================
  function mostrarCargando() {
    eventosContainer.innerHTML = `
      <div class="col-span-full text-center py-12">
        <i class="fa-solid fa-spinner fa-spin text-4xl text-indigo-500 mb-4"></i>
        <p class="text-gray-600">Cargando eventos...</p>
      </div>
    `;
  }

  function mostrarSinEventos() {
    eventosContainer.innerHTML = `
      <div class="col-span-full text-center py-12">
        <div class="max-w-md mx-auto">
          <i class="fa-regular fa-calendar-xmark text-6xl text-gray-300 mb-4"></i>
          <h3 class="text-xl font-semibold text-gray-700 mb-2">No hay eventos disponibles</h3>
          <p class="text-gray-500 mb-6">Aún no se han creado eventos. ${token ? '¡Crea tu primer evento!' : ''}</p>
          ${token ? `
            <a href="/event/create-event" class="inline-flex items-center px-6 py-3 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">
              <i class="fa-solid fa-plus mr-2"></i> Crear evento
            </a>
          ` : ''}
        </div>
      </div>
    `;
  }

  function mostrarError(mensaje) {
    eventosContainer.innerHTML = `
      <div class="col-span-full">
        <div class="bg-red-50 border border-red-200 rounded-lg p-6 text-center">
          <i class="fa-solid fa-exclamation-triangle text-3xl text-red-500 mb-3"></i>
          <p class="text-red-700 font-medium">Error al cargar eventos</p>
          <p class="text-red-600 text-sm mt-2">${mensaje}</p>
          <button onclick="location.reload()" class="mt-4 px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700">
            Intentar nuevamente
          </button>
        </div>
      </div>
    `;
  }

  function mostrarMensaje(mensaje, tipo = 'info') {
    const mensajeDiv = document.createElement('div');
    mensajeDiv.className = 'fixed top-4 right-4 z-50 px-6 py-4 rounded-lg shadow-lg animate-fade-in';
    
    if (tipo === 'success') {
      mensajeDiv.className += ' bg-green-100 text-green-700 border border-green-200';
    } else if (tipo === 'error') {
      mensajeDiv.className += ' bg-red-100 text-red-700 border border-red-200';
    } else {
      mensajeDiv.className += ' bg-blue-100 text-blue-700 border border-blue-200';
    }

    mensajeDiv.innerHTML = `
      <div class="flex items-center gap-3">
        <i class="fa-solid ${tipo === 'success' ? 'fa-check-circle' : tipo === 'error' ? 'fa-exclamation-circle' : 'fa-info-circle'} text-xl"></i>
        <span class="font-medium">${mensaje}</span>
      </div>
    `;

    document.body.appendChild(mensajeDiv);

    setTimeout(() => {
      mensajeDiv.style.opacity = '0';
      setTimeout(() => mensajeDiv.remove(), 300);
    }, 3000);
  }

  // ========================================
  // INICIALIZAR
  // ========================================
  cargarEventos();

})();