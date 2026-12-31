/* Turnito: asistente con respuestas guiadas (sin IA, sin diagnósticos). Ventana propia, no ventana del navegador. */
(() => {
  'use strict';
  const boton = document.getElementById('chat-boton'), ventana = document.getElementById('chat-ventana');
  if (!boton) return;
  const msgs = document.getElementById('chat-mensajes'), opc = document.getElementById('chat-opciones');
  const wa = document.querySelector('a[href^="https://wa.me/"]')?.href || '#';
  const respuestas = {
    reservar: ['¿Cómo reservo?', 'Usa el buscador de esta página: elige especialidad, toma un boleto de horario libre y crea tu cuenta de paciente. La reserva queda hecha al instante.', 'Ir al buscador', '#buscar'],
    precios: ['Precios', 'Las consultas van desde Bs 120 (Medicina general) hasta Bs 250 (Cardiología). Cada tarjeta de especialidad muestra su precio y duración. Son valores de ejemplo.', 'Ver especialidades', '#especialidades'],
    cancelar: ['Cambiar o cancelar', 'Desde tu panel puedes reprogramar o cancelar con al menos 4 horas de anticipación. Si falta menos, escribe a recepción.', 'Ingresar a mi panel', '/ingresar'],
    turno: ['Mi turno', 'Con el código de tu cita y tu cédula ves cuántas personas esperan antes que tú.', 'Seguir mi turno', '/turno'],
    donde: ['Dónde y cuándo', 'Atendemos de lunes a viernes de 8:00 a 18:00 y sábados de 9:00 a 12:00, en las sedes Equipetrol y Urbarí (direcciones de ejemplo).', null, null],
    urgencia: ['Tengo una urgencia', 'MediBook es para citas programadas y no da diagnósticos. Ante una urgencia, acude ahora al servicio de emergencias más cercano.', null, null],
    humano: ['Hablar con recepción', 'Con gusto: recepción te atiende por WhatsApp (número de ejemplo).', 'Abrir WhatsApp', wa],
  };
  const mk = (cls, txt) => { const d = document.createElement('div'); d.className = cls; d.textContent = txt; return d; };
  const decir = (quien, txt, enlace) => {
    const b = mk(quien === 'bot' ? 'max-w-[85%] rounded-2xl rounded-bl-sm bg-white px-3 py-2 text-left shadow-sm' : 'ml-auto max-w-[85%] rounded-2xl rounded-br-sm bg-ciruela-600 px-3 py-2 text-left text-white', txt);
    if (enlace) { const a = document.createElement('a'); a.href = enlace[1]; a.textContent = enlace[0]; a.className = 'mt-2 block font-bold text-ciruela-700 underline'; if (enlace[1].startsWith('http')) { a.target = '_blank'; a.rel = 'noopener noreferrer'; } b.append(a); }
    msgs.append(b); msgs.scrollTop = msgs.scrollHeight;
  };
  Object.entries(respuestas).forEach(([k, [t]]) => {
    const b = document.createElement('button'); b.type = 'button'; b.textContent = t;
    b.className = 'rounded-full border border-ciruela-200 bg-ciruela-50 px-3 py-1.5 text-xs font-bold text-ciruela-800 transition hover:bg-mostaza-200';
    b.addEventListener('click', () => { const [, r, et, url] = respuestas[k]; decir('yo', t); setTimeout(() => decir('bot', r, et ? [et, url] : null), 250); });
    opc.append(b);
  });
  let saludo = false;
  const alternar = (abrir) => {
    ventana.hidden = !abrir; boton.setAttribute('aria-expanded', String(abrir));
    if (abrir && !saludo) { saludo = true; decir('bot', '¡Hola! Soy Turnito, el asistente del cuaderno de turnos. Elige una opción y te ayudo.'); }
  };
  boton.addEventListener('click', () => alternar(ventana.hidden));
  document.querySelector('[data-chat-cerrar]').addEventListener('click', () => alternar(false));
  document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && !ventana.hidden) alternar(false); });
})();
