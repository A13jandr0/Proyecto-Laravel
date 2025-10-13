export function createCard(item) {
  const card = document.createElement('article');
  card.className = 'bg-white rounded-xl shadow-sm overflow-hidden flex flex-col border border-gray-200';

  const imgSrc =
    (item?.imagenPrincipal && item.imagenPrincipal.url) ||
    (Array.isArray(item?.imagenes) && item.imagenes[0]) || null;

  const imgHtml = imgSrc
    ? `<img src="${imgSrc}" class="h-40 w-full object-cover" alt="img">`
    : `<div class="h-40 w-full grid place-content-center bg-gray-100 text-gray-500">
         <i class="fa-regular fa-image text-3xl mb-1"></i><span class="text-xs">Sin imagen</span>
       </div>`;

  const estado = (item?.estado || '').toLowerCase();
  const tipo = item?.tipoEvento || item?.tipo_evento || '';
  const badgeEstado = estado
    ? `<span class="text-xs px-2 py-1 rounded-full
       ${estado==='publicado'?'bg-green-100 text-green-700'
        :estado==='borrador'?'bg-yellow-100 text-yellow-700'
        :'bg-rose-100 text-rose-700'}">${estado}</span>` : '';

  const fecha = item?.fechaInicio || item?.fecha_inicio || '';
  const ciudad = item?.locacion?.ciudad || item?.ubicacion?.ciudad || item?.locacion || '';

  const fechaLegible = (f) => {
    const d = new Date(f); if (isNaN(d)) return '';
    return d.toLocaleDateString('es-ES',{day:'2-digit',month:'short',year:'numeric'});
  };

  const voluntarios = Number(item?.voluntarios_count ?? 0);

  card.innerHTML = `
    ${imgHtml}
    <div class="p-4 flex-1 flex flex-col">
      <div class="flex items-center gap-2 mb-2">
        <span class="text-xs bg-blue-100 text-blue-800 px-2 py-1 rounded-full">Evento</span>
        ${tipo?`<span class="text-xs bg-cyan-100 text-cyan-800 px-2 py-1 rounded-full">${tipo}</span>`:''}
        ${badgeEstado}
      </div>
      <h3 class="font-semibold text-lg mb-2 line-clamp-2">${item?.titulo || 'Sin título'}</h3>
      ${fecha?`<p class="text-sm text-gray-600"><i class="fa-regular fa-calendar mr-1"></i>${fechaLegible(fecha)}</p>`:''}
      ${ciudad?`<p class="text-sm text-gray-600"><i class="fa-solid fa-location-dot mr-1"></i>${ciudad}</p>`:''}
      <div class="mt-auto pt-3 border-t flex items-center justify-between text-sm">
        <span class="inline-flex items-center gap-1 text-gray-700">
          <i class="fa-solid fa-user-group"></i><strong>${voluntarios}</strong> voluntario${voluntarios===1?'':'s'}
        </span>
        <button type="button" class="btn-ver-vol text-cyan-600 hover:text-cyan-800 underline">Ver lista</button>
      </div>
    </div>
  `;
  card.dataset.eventId = item._id || item.id || '';
  return card;
}
