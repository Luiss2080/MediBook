/* MediBook · comportamiento común: modales de dos columnas, confirmaciones propias, menú, Ctrl K. Sin dependencias. */
(() => {
  'use strict';
  const $ = (s, r = document) => r.querySelector(s);
  const $$ = (s, r = document) => [...r.querySelectorAll(s)];
  const pila = [];

  /* ---------- Modales (Escape cierra solo el de encima) ---------- */
  function abrir(m) {
    if (!m || pila.includes(m)) return;
    m.hidden = false;
    m.classList.remove('hidden');
    pila.push(m);
    document.documentElement.classList.add('overflow-hidden');
    (m.querySelector('[autofocus],input:not([type=hidden]),select,textarea,button[data-cerrar]') || m).focus?.();
  }
  function cerrar(m) {
    if (!m) return;
    m.hidden = true;
    m.classList.add('hidden');
    const i = pila.indexOf(m);
    if (i >= 0) pila.splice(i, 1);
    if (!pila.length) document.documentElement.classList.remove('overflow-hidden');
  }
  window.MediBookModal = { abrir, cerrar };

  document.addEventListener('click', (ev) => {
    const abre = ev.target.closest('[data-modal]');
    if (abre) { ev.preventDefault(); abrir(document.getElementById(abre.dataset.modal)); return; }
    const cierra = ev.target.closest('[data-cerrar]');
    if (cierra) { cerrar(cierra.closest('[data-ventana]')); return; }
    if (ev.target.matches('[data-ventana]')) cerrar(ev.target);
  });
  document.addEventListener('keydown', (ev) => {
    if (ev.key === 'Escape' && pila.length) { ev.preventDefault(); cerrar(pila[pila.length - 1]); }
  });

  /* ---------- Confirmación propia (nunca window.confirm) ---------- */
  document.addEventListener('submit', (ev) => {
    const f = ev.target;
    if (!f.dataset.confirmar || f.dataset.confirmado) return;
    ev.preventDefault();
    const m = $('#confirmacion');
    if (!m) return;
    $('[data-conf-texto]', m).textContent = f.dataset.confirmar;
    $('[data-conf-titulo]', m).textContent = f.dataset.titulo || 'Confirma esta acción';
    /* El dato de lo que se va a tocar sale de la propia fila de la tabla (etiqueta y valor de cada celda). */
    const lista = $('[data-conf-lista]', m);
    const fila = f.closest('tr');
    lista.textContent = '';
    if (fila) {
      $$('.td[data-label]', fila).forEach((td) => {
        if (td.classList.contains('td-acciones')) return;
        const valor = td.innerText.replace(/\s+/g, ' ').trim();
        if (!valor || lista.children.length >= 12) return;
        const r = document.createElement('div');
        r.className = 'flex items-baseline justify-between gap-3 border-b border-ciruela-100 pb-1 last:border-0';
        const dt = document.createElement('dt'); dt.className = 'text-xs font-bold uppercase text-slate-600'; dt.textContent = td.dataset.label;
        const dd = document.createElement('dd'); dd.className = 'text-right font-bold text-tinta'; dd.textContent = valor;
        r.append(dt, dd); lista.append(r);
      });
    }
    $('[data-conf-dato]', m).hidden = !lista.children.length;
    const ok = $('[data-conf-ok]', m);
    $('[data-conf-ok-t]', m).textContent = f.dataset.boton || 'Confirmar';
    ok.className = (f.dataset.peligro === '0' ? 'btn-primario' : 'btn-peligro') + ' group !rounded-2xl !px-4 !py-3.5 !text-sm font-black uppercase tracking-wider';
    ok.onclick = () => { f.dataset.confirmado = '1'; cerrar(m); f.requestSubmit(); };
    abrir(m);
  });

  /* ---------- Menú lateral: grupos plegables y móvil ---------- */
  $$('[data-grupo]').forEach((g) => {
    const clave = 'medibook.grupo.' + g.dataset.grupo;
    const guardado = localStorage.getItem(clave);
    if (guardado !== null && !g.querySelector('[aria-current=page]')) g.open = guardado === '1';
    g.addEventListener('toggle', () => localStorage.setItem(clave, g.open ? '1' : '0'));
  });
  const lateral = $('#lateral');
  $$('[data-menu]').forEach((b) => b.addEventListener('click', () => {
    const cerrado = lateral.classList.toggle('-translate-x-full');
    $('#velo')?.classList.toggle('hidden', cerrado);
  }));
  $('#velo')?.addEventListener('click', () => { lateral.classList.add('-translate-x-full'); $('#velo').classList.add('hidden'); });
  /* «Necesito…» abre WhatsApp con el texto escrito (la CSP no permite enviar el formulario fuera del sitio). */
  document.addEventListener('submit', (ev) => {
    const f = ev.target.closest('form[data-wa]');
    if (!f) return;
    ev.preventDefault();
    const t = (new FormData(f).get('necesito') || '').toString().trim();
    window.open('https://wa.me/' + (f.dataset.wa || '59170000000') + '?text=' + encodeURIComponent('Hola, quiero ' + (t || 'información') + ' (consulta desde la web de MediBook).'), '_blank', 'noopener');
  });
  /* Aparición suave al desplazarse (con movimiento reducido todo se ve de inmediato). */
  if ('IntersectionObserver' in window && !matchMedia('(prefers-reduced-motion: reduce)').matches) {
    document.documentElement.classList.add('js');
    const ob = new IntersectionObserver((es) => es.forEach((x) => { if (x.isIntersecting) { x.target.classList.add('visto'); ob.unobserve(x.target); } }), { threshold: 0.12 });
    $$('[data-rev]').forEach((el) => ob.observe(el));
    /* Respaldo: nada animado puede quedar invisible. */
    setTimeout(() => $$('[data-rev]').forEach((el) => el.classList.add('visto')), 2500);
  }
  /* Los selectores de los listados aplican el filtro al cambiar. */
  document.addEventListener('change', (e) => { if (e.target.matches('select[data-auto]') && e.target.form) e.target.form.submit(); });

  /* Plegar el menú lateral (se recuerda) y reloj del encabezado. */
  const raizHtml = document.documentElement;
  if (localStorage.getItem('medibook.lateral') === '0') raizHtml.classList.add('lateral-plegado');
  $$('[data-plegar],[data-plegar-abrir]').forEach((b) => b.addEventListener('click', () => {
    if (matchMedia('(max-width: 1023px)').matches) { lateral.classList.add('-translate-x-full'); $('#velo')?.classList.add('hidden'); return; }
    localStorage.setItem('medibook.lateral', raizHtml.classList.toggle('lateral-plegado') ? '0' : '1');
  }));
  const reloj = $('[data-reloj]');
  if (reloj) setInterval(() => { reloj.textContent = new Date().toLocaleTimeString('es-BO', { hour: '2-digit', minute: '2-digit', hour12: false, timeZone: 'America/La_Paz' }); }, 20000);
  /* Acciones del panel: copiar enlace e imprimir. */
  document.addEventListener('click', (ev) => {
    const c = ev.target.closest('[data-copiar]');
    if (c) { navigator.clipboard?.writeText(location.href); const t = c.lastChild; const o = t.textContent; t.textContent = '¡Copiado!'; setTimeout(() => { t.textContent = o; }, 1500); }
    if (ev.target.closest('[data-imprimir]')) window.print();
  });

  /* ---------- Ctrl K: buscador de secciones ---------- */
  const paleta = $('#paleta');
  if (paleta) {
    const entrada = $('input', paleta);
    const items = $$('[data-paleta-item]', paleta);
    let activo = 0;
    const vis = () => items.filter((i) => !i.hidden);
    const marcar = () => vis().forEach((i, n) => i.classList.toggle('bg-ciruela-50', n === activo));
    const filtrar = () => {
      const q = entrada.value.trim().toLowerCase();
      items.forEach((i) => { i.hidden = !i.dataset.paletaItem.toLowerCase().includes(q); });
      $('[data-paleta-vacio]', paleta).hidden = vis().length > 0;
      activo = 0;
      marcar();
    };
    const abrirPaleta = () => { entrada.value = ''; filtrar(); abrir(paleta); };
    document.addEventListener('keydown', (ev) => {
      if ((ev.ctrlKey || ev.metaKey) && ev.key.toLowerCase() === 'k') { ev.preventDefault(); abrirPaleta(); }
    });
    $$('[data-paleta]').forEach((b) => b.addEventListener('click', abrirPaleta));
    entrada.addEventListener('input', filtrar);
    entrada.addEventListener('keydown', (ev) => {
      const v = vis();
      if (ev.key === 'ArrowDown') { activo = Math.min(v.length - 1, activo + 1); marcar(); ev.preventDefault(); }
      if (ev.key === 'ArrowUp') { activo = Math.max(0, activo - 1); marcar(); ev.preventDefault(); }
      if (ev.key === 'Enter' && v[activo]) location.href = v[activo].getAttribute('href');
    });
  }

  document.addEventListener('click', (ev) => { if (ev.target.closest('[data-imprimir]')) window.print(); });

  /* ---------- Avisos que se atenúan solos y copiar ---------- */
  $$('[data-aviso]').forEach((a) => setTimeout(() => a.classList.add('opacity-0', 'transition'), 6000));
  $$('[data-copiar]').forEach((b) => b.addEventListener('click', async () => {
    try { await navigator.clipboard.writeText(b.dataset.copiar); b.dataset.listo = '1'; } catch (e) { /* sin permisos */ }
  }));

})();
