// public/scripts/events/components/card-event.js

/**
 * Tarjeta de evento/mega-evento.
 * Acepta shape flexible:
 *  - imagenPrincipal?.url | imagen?.url | imagenes[0]
 *  - titulo
 *  - estado: publicado | borrador | cancelado | convocatoria | organizacion
 *  - type: 'mega' | 'evento'
 *  - locacion?.ciudad | ubicacion?.ciudad
 *  - fechaInicio | fecha
 *  - _id | id
 */
export function createCard(item) {
  const card = document.createElement('article');
  card.className =
    'bg-white rounded-xl shadow-sm hover:shadow-md transition-all duration-200 ' +
    'overflow-hidden flex flex-col border border-gray-200 cursor-pointer hover-card';

  // Imagen de portada (prioridad: imagenPrincipal.url -> imagen.url -> imagenes[0])
  const imgSrc =
    (item?.imagenPrincipal && item.imagenPrincipal.url) ||
    (item?.imagen && item.imagen.url) ||
    (Array.isArray(item?.imagenes) && item.imagenes.length ? item.imagenes[0] : null);

  const imgHtml = imgSrc
    ? `<img src="${imgSrc}" class="h-44 w-full object-cover" alt="cover">`
    : `<div class="h-44 w-full flex items-center justify-center bg-gray-100 text-gray-500">
         <i class="fa-regular fa-image text-xl"></i>
       </div>`;

  // Badges
  const estado = (item?.estado || '').toLowerCase();
  const badgeEstado = estado
    ? `<span class="text-xs px-2 py-1 rounded-full
        ${estado === 'publicado'     ? 'bg-green-100 text-green-700'
        : estado === 'borrador'      ? 'bg-yellow-100 text-yellow-700'
        : estado === 'cancelado'     ? 'bg-rose-100 text-rose-700'
        : estado === 'convocatoria'  ? 'bg-blue-100 text-blue-700'
        : estado === 'organizacion'  ? 'bg-purple-100 text-purple-700'
        : 'bg-gray-100 text-gray-700'}">${item.estado}</span>`
    : '';

  const tipoBadge =
    (item?.type || '').toLowerCase() === 'mega'
      ? `<span class="text-xs bg-purple-100 text-purple-800 px-2 py-1 rounded-full">Mega-Evento</span>`
      : `<span class="text-xs bg-blue-100 text-blue-800 px-2 py-1 rounded-full">Evento</span>`;

  // Locación y fecha
  const ciudad = item?.locacion?.ciudad || item?.ubicacion?.ciudad || '';
  const fecha = item?.fechaInicio || item?.fecha || '';

  // Helper de fecha legible
  const fechaLegible = (f) => {
    try {
      const d = new Date(f);
      if (isNaN(d)) return '';
      return d.toLocaleDateString(undefined, {
        year: 'numeric',
        month: 'short',
        day: '2-digit',
      });
    } catch {
      return '';
    }
  };

  card.innerHTML = `
    ${imgHtml}
    <div class="p-4 flex-1 flex flex-col">
      <div class="flex items-center gap-2 mb-2">
        ${tipoBadge}
        ${badgeEstado}
      </div>

      <h3 class="font-semibold text-lg mb-2 line-clamp-2">${item?.titulo || 'Sin título'}</h3>

      ${fecha ? `
        <p class="text-sm text-gray-600 mb-1">
          <i class="fa-regular fa-calendar mr-1"></i>
          ${fechaLegible(fecha)}
        </p>` : ''}

      ${ciudad ? `
        <p class="text-sm text-gray-600 mb-3">
          <i class="fa-solid fa-location-dot mr-1"></i>
          ${ciudad}
        </p>` : ''}

      <div class="mt-auto pt-3 border-t text-xs text-gray-500">
        <span>ID: ${item?._id || item?.id || '—'}</span>
      </div>
    </div>
  `;

  // Dataset útil para handlers externos
  card.dataset.eventId = item?._id || item?.id || '';
  card.dataset.estado = estado || '';
  card.dataset.tipo = (item?.type || 'evento').toLowerCase();

  return card;
}
