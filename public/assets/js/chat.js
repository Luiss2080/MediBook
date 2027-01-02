/* Turnito: asistente con respuestas guiadas (sin IA, sin diagnósticos). Ventana propia de dos columnas. */
(() => {
  'use strict';
  const raiz = document.getElementById('chat');
  if (!raiz) return;
  const $ = (s) => raiz.querySelector(s);
  const faq = JSON.parse(raiz.dataset.faq), wa = raiz.dataset.wa;
  const boton = $('#chat-boton'), ventana = $('#chat-ventana'), msgs = $('#chat-mensajes'), acciones = $('#chat-acciones');
  const saludo = $('#chat-saludo'), form = $('#chat-form'), texto = $('#chat-texto');
  const lento = !matchMedia('(prefers-reduced-motion: reduce)').matches;
  const sinTildes = (s) => s.toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '');
  let actual = -1, iniciado = false, escribiendo = null;

  /* La conversación se recuerda mientras dure la pestaña (solo texto, nunca HTML). */
  const leer = () => { try { return JSON.parse(sessionStorage.getItem('mb-chat')) || []; } catch { return []; } };
  const burbuja = (quien, txt, recordar = true) => {
    if (recordar) sessionStorage.setItem('mb-chat', JSON.stringify([...leer(), [quien, txt]].slice(-30)));
    const b = document.createElement('div');
    b.className = quien === 'bot' ? 'w-fit max-w-[88%] rounded-2xl rounded-bl-sm bg-white px-3.5 py-2.5 text-left leading-relaxed text-slate-800 shadow-sm ring-1 ring-ciruela-100 animate-subir' : 'ml-auto w-fit max-w-[88%] rounded-2xl rounded-br-sm bg-ciruela-700 px-3.5 py-2.5 text-left text-white animate-subir';
    b.textContent = txt; msgs.append(b); msgs.scrollTop = msgs.scrollHeight; return b;
  };
  const puntos = () => {
    const d = document.createElement('div');
    d.className = 'flex w-16 items-center justify-center gap-1 rounded-2xl rounded-bl-sm bg-white px-3 py-3 shadow-sm ring-1 ring-ciruela-100';
    d.setAttribute('aria-label', 'Turnito está escribiendo');
    d.innerHTML = '<span class="h-2 w-2 animate-pulso rounded-full bg-ciruela-400"></span><span class="h-2 w-2 animate-pulso rounded-full bg-ciruela-400 [animation-delay:.2s]"></span><span class="h-2 w-2 animate-pulso rounded-full bg-ciruela-400 [animation-delay:.4s]"></span>';
    msgs.append(d); msgs.scrollTop = msgs.scrollHeight; return d;
  };
  const marcar = (id) => raiz.querySelectorAll('[data-faq-id]').forEach((b) => (b.dataset.faqId === id ? b.setAttribute('aria-current', 'true') : b.removeAttribute('aria-current')));

  const llamado = (f) => {
    const a = $('[data-chat-llamado]'), url = f?.u === 'wa' ? wa : f?.u;
    if (f?.a && url) { a.href = url; a.querySelector('span').textContent = f.a; a.hidden = false; if (url.startsWith('http')) { a.target = '_blank'; a.rel = 'noopener noreferrer'; } else { a.removeAttribute('target'); } }
    else { a.href = '/#buscar'; a.querySelector('span').textContent = 'Reservar cita'; a.removeAttribute('target'); }
    acciones.hidden = false;
  };
  const responder = (txt, f) => {
    clearTimeout(escribiendo); acciones.hidden = true;
    const p = puntos();
    escribiendo = setTimeout(() => { p.remove(); burbuja('bot', txt); llamado(f); }, lento ? 650 : 0);
  };
  const preguntar = (i) => {
    const f = faq[i]; actual = i; marcar(f.id); burbuja('yo', f.q); responder(f.r, f);
  };
  const buscar = (q) => {
    const palabras = sinTildes(q).split(/[^a-z0-9]+/).filter((w) => w.length > 2);
    let mejor = -1, puntaje = 0;
    faq.forEach((f, i) => { const k = sinTildes(f.k + ' ' + f.q); const s = palabras.reduce((n, w) => n + (k.includes(w) ? 1 : 0), 0); if (s > puntaje) { puntaje = s; mejor = i; } });
    if (mejor >= 0) return preguntarTexto(q, mejor);
    burbuja('yo', q); actual = -1; marcar('');
    responder('No tengo una respuesta guiada para eso. Elige una pregunta de la lista o escribe a recepción por WhatsApp (número de ejemplo).', { a: 'Abrir WhatsApp', u: 'wa' });
  };
  const preguntarTexto = (q, i) => { const f = faq[i]; actual = i; marcar(f.id); burbuja('yo', q); responder(f.r, f); };

  const saludar = () => {
    burbuja('bot', '¡Hola! Soy Turnito, el asistente del cuaderno de turnos. Elige una pregunta de la lista o escríbeme lo que necesitas.');
  };
  const flujo = window.MBFlujo({ msgs, burbuja, especialidades: JSON.parse(raiz.dataset.esp), numero: raiz.dataset.numero });
  const reiniciar = () => {
    clearTimeout(escribiendo); sessionStorage.removeItem('mb-chat'); sessionStorage.removeItem('mb-pedido'); flujo.espera = null;
    msgs.textContent = ''; acciones.hidden = true; marcar(''); actual = -1; saludar();
  };
  const restaurar = () => { const h = leer(); if (!h.length) return saludar(); h.forEach(([q, t]) => burbuja(q, t, false)); flujo.restaurar(); };
  const alternar = (abrir) => {
    ventana.hidden = !abrir; boton.setAttribute('aria-expanded', String(abrir)); saludo.hidden = true; sessionStorage.setItem('mb-saludo', '1');
    document.body.classList.toggle('overflow-hidden', abrir && innerWidth < 640);
    if (abrir) { if (!iniciado) { iniciado = true; restaurar(); } setTimeout(() => texto.focus(), 50); } else boton.focus();
  };
  const rapidas = $('#chat-rapidas');
  ['reservar', 'precios', 'turno'].forEach((id) => { const i = faq.findIndex((f) => f.id === id); const b = document.createElement('button'); b.type = 'button'; b.textContent = faq[i].q; b.className = 'rounded-full border border-ciruela-200 bg-ciruela-50 px-3 py-1 text-xs font-bold text-ciruela-800 hover:bg-mostaza-200'; b.addEventListener('click', () => preguntar(i)); rapidas.append(b); });

  boton.addEventListener('click', () => alternar(ventana.hidden));
  $('[data-chat-cerrar]').addEventListener('click', () => alternar(false));
  $('[data-chat-reiniciar]').addEventListener('click', reiniciar);
  $('[data-chat-pedido]').addEventListener('click', () => { acciones.hidden = true; flujo.empezar(); });
  /* Temas: filtran la lista de preguntas. */
  raiz.querySelectorAll('[data-tema]').forEach((t) => t.addEventListener('click', () => {
    raiz.querySelectorAll('[data-tema]').forEach((o) => o.setAttribute('aria-pressed', String(o === t)));
    raiz.querySelectorAll('[data-faq-id]').forEach((b) => { b.parentElement.hidden = !!t.dataset.tema && !t.dataset.tema.split(' ').includes(b.dataset.faqId); });
  }));
  ventana.addEventListener('keydown', (e) => {
    if (e.key !== 'Tab') return;
    const f = [...ventana.querySelectorAll('button,a[href],input,textarea')].filter((x) => x.offsetParent);
    const borde = e.shiftKey ? f[0] : f[f.length - 1];
    if (document.activeElement === borde) { e.preventDefault(); (e.shiftKey ? f[f.length - 1] : f[0]).focus(); }
  });
  $('[data-chat-abrir]').addEventListener('click', () => alternar(true));
  $('[data-saludo-cerrar]').addEventListener('click', () => { saludo.hidden = true; sessionStorage.setItem('mb-saludo', '1'); });
  $('[data-chat-sig]').addEventListener('click', () => preguntar((actual + 1) % faq.length));
  raiz.querySelectorAll('[data-faq-id]').forEach((b) => b.addEventListener('click', () => preguntar(faq.findIndex((f) => f.id === b.dataset.faqId))));
  form.addEventListener('submit', (e) => { e.preventDefault(); const q = texto.value.trim(); if (!q) return; texto.value = ''; if (flujo.espera) flujo.espera(q); else buscar(q); });
  document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && !ventana.hidden && !document.querySelector('#cajon:not([hidden])')) alternar(false); });
  if (!sessionStorage.getItem('mb-saludo')) setTimeout(() => { if (ventana.hidden) saludo.hidden = false; }, 4000);
})();
