// public/scripts/home-ong.js
import { createCard } from './events/components/card-event.js';

const token       = localStorage.getItem('token');
const tipoUsuario = localStorage.getItem('tipo_usuario');
const sqlUserId   = localStorage.getItem('sqlUserId');

if (!token || tipoUsuario !== 'ONG') {
  localStorage.clear();
  window.location.href = '/';
  throw new Error('Acceso no permitido');
}

document.getElementById('orgName').textContent =
  localStorage.getItem('nombre_usuario') ?? '';
const actionsBox = document.getElementById('actions');

// Botones de navegación
[
  { txt: 'DHevento',          route: '/DEV/DachE.html' },
  { txt: 'DHmega-evento',     route: '/DME/DachME.html' },
  { txt: 'Crear evento',      route: '/eventos/crear' },
  { txt: 'Crear mega-evento', route: '/mega-eventos/crear' },
].forEach(({ txt, route }) => {
  const btn = document.createElement('button');
  btn.textContent = txt;
  btn.className =
    'px-4 py-2 rounded-xl text-white font-semibold shadow-md transition-all ' +
    'bg-gradient-to-r from-[#36C974] to-[#21BFC4] hover:from-[#3883D3] hover:to-[#21BFC4]';
  btn.onclick = () => (window.location.href = route);
  actionsBox.append(btn);
});

// Acción de logout
document.getElementById('logoutBtn').onclick = () => {
  localStorage.clear();
  window.location.href = '/';
};

// Elementos del DOM
const cont       = document.getElementById('eventsContainer');
const selTipo    = document.getElementById('filtroTipo');
const selEstado  = document.getElementById('filtroEstado');
const txtBuscar  = document.getElementById('filtroTexto');

// Helpers
const BASE = (window.API_BASE_URL || '').replace(/\/+$/,'');
function api(url){ return `${BASE}${url}`; }

// FETCH de eventos simples (del usuario autenticado)
async function fetchEventos() {
  const res  = await fetch(api(`/api/events/ong/${encodeURIComponent(sqlUserId)}`), {
    headers: { 
      'Authorization': `Bearer ${token}`,
      'Accept': 'application/json'
    }
  });
  const json = await res.json();
  if (!json.success) throw new Error(json.error || 'Error al cargar eventos');
  return json.eventos.map(e => ({ ...e, type: 'evento' }));
}

// FETCH de mega-eventos (del usuario autenticado)
async function fetchMegaEventos() {
  const res  = await fetch(api(`/api/mega-eventos/ong/${encodeURIComponent(sqlUserId)}`), {
    headers: { 
      'Authorization': `Bearer ${token}`,
      'Accept': 'application/json'
    }
  });
  const json = await res.json();
  if (!json.success) throw new Error(json.error || 'Error al cargar mega-eventos');
  return json.megaEventos.map(me => ({ ...me, type: 'mega' }));
}

// Unificar todos los items
async function fetchAllItems() {
  const [eventos, mega] = await Promise.all([fetchEventos(), fetchMegaEventos()]);
  return [...mega, ...eventos];
}

// Renderizado
function render(items) {
  cont.innerHTML = '';

  const tipoF = selTipo.value;
  const estF  = selEstado.value.toLowerCase();
  const q     = (txtBuscar.value || '').toLowerCase();

  const visibles = items.filter(it => {
    if (tipoF !== 'todos' && it.type !== tipoF) return false;
    if (estF !== 'todos' && (it.estado || '').toLowerCase() !== estF) return false;
    if (q && !(it.titulo || '').toLowerCase().includes(q)) return false;
    return true;
  });

  if (!visibles.length) {
    cont.innerHTML = '<p class="col-span-full text-center text-gray-500">Sin resultados</p>';
    return;
  }

  visibles.forEach(it => {
    const card = createCard(it);

    if (it.type === 'mega') {
      card.classList.add('border-emerald-500');
    } else {
      card.classList.add('border-cyan-500');
    }

    card.onclick = () => {
      if (it.type === 'mega') {
        window.location.href = `/pages/event/mega/detalle-mega-evento.html?id=${it._id}`;
      } else {
        window.location.href = `/pages/event/detalle-evento.html?id=${it._id}`;
      }
    };

    cont.append(card);
  });
}

// Inicializar
let allItems = [];

fetchAllItems()
  .then(data => {
    allItems = data;
    document.getElementById('titulo').textContent = 'Mis Eventos & Mega-Eventos';
    render(allItems);
  })
  .catch(err => {
    cont.innerHTML = `<p class="col-span-full text-red-500 text-center">${err.message}</p>`;
  });

[selTipo, selEstado, txtBuscar].forEach(el =>
  el.addEventListener(
    el.tagName === 'INPUT' ? 'input' : 'change',
    () => render(allItems)
  )
);
