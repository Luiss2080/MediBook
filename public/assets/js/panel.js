/* MediBook · módulos del panel: ventanas Ver, Nuevo y Editar, y selector de horarios libres. */
(() => {
  'use strict';
  const $ = (s, r = document) => r.querySelector(s);
  const $$ = (s, r = document) => [...r.querySelectorAll(s)];
  const cfg = JSON.parse($('#cfg-modulo')?.textContent || '{}');
  const ver = $('#m-ver');
  const modalForm = $('#m-form');
  const form = $('#m-form form');
  const mk = (tag, cls, txt) => { const e = document.createElement(tag); if (cls) e.className = cls; if (txt !== undefined) e.textContent = txt; return e; };

  /* ---------- Ver ---------- */
  function abrirVer(d) {
    $('[data-v-titulo]', ver).textContent = d.titulo;
    $('[data-v-sub]', ver).textContent = d.sub;
    const panel = $('[data-v-panel]', ver); panel.textContent = '';
    d.panel.forEach((x) => {
      const r = mk('div', 'rounded-xl bg-white/15 px-3 py-2');
      r.append(mk('dt', 'text-[11px] font-bold uppercase tracking-wide opacity-80', x.l), mk('dd', 'text-sm font-extrabold', x.v));
      panel.append(r);
    });
    const det = $('[data-v-detalle]', ver); det.textContent = '';
    d.detalle.forEach((x) => {
      const r = mk('div', 'rounded-xl border border-ciruela-100 bg-ciruela-50/50 px-3 py-2');
      r.append(mk('dt', 'text-[11px] font-bold uppercase tracking-wide text-ciruela-700', x.l), mk('dd', 'whitespace-pre-line break-words text-sm font-semibold text-tinta', x.v));
      det.append(r);
    });
    if (d.detalle.length % 2 === 1) det.lastElementChild.classList.add('sm:col-span-2');
    if (!d.detalle.length) det.append(mk('p', 'text-sm text-slate-600 sm:col-span-2', d.sub));
    MediBookModal.abrir(ver);
  }

  /* ---------- Nuevo / Editar ---------- */
  function abrirForm(d) {
    const nuevo = !d;
    form.reset();
    $('[name=id]', form).value = nuevo ? '' : d.id;
    $('[data-f-titulo]', form).textContent = (nuevo ? (['cita', 'consulta', 'especialidad'].includes(cfg.singular) ? 'Nueva ' : 'Nuevo ') : (cfg.slug === 'citas' && cfg.rol === 'paciente' ? 'Reprogramar ' : 'Editar ')) + cfg.singular;
    $('[data-f-ayuda]', form).textContent = nuevo ? 'Completa los datos y guarda.' : 'Cambia solo lo que haga falta.';
    $$('[data-crea]', form).forEach((w) => {
      const aplica = nuevo ? w.dataset.crea === '1' : w.dataset.edita === '1';
      w.hidden = !aplica;
      $$('input,select,textarea', w).forEach((i) => { i.disabled = !aplica; });
    });
    if (d) {
      Object.entries(d.raw).forEach(([k, v]) => {
        const i = form.elements[k];
        if (i && v !== null && i.type !== 'password' && !(i instanceof RadioNodeList)) i.value = String(v);
      });
    }
    const h = $('[data-horario]', form);
    if (h) iniciarHorario(h, d);
    MediBookModal.abrir(modalForm);
  }

  /* ---------- Horarios libres (consulta al servidor) ---------- */
  function iniciarHorario(h, d) {
    const fecha = $('[name=fecha]', h), hora = $('[name=hora]', h), msg = $('[data-horario-msg]', h);
    const doc = form.elements.doctor_id;
    const cargar = async (conservar) => {
      const docId = d ? d.raw.doctor_id : doc?.value;
      if (!docId || !fecha.value) { hora.textContent = ''; hora.append(new Option('Elige primero doctor y fecha', '')); return; }
      msg.textContent = 'Buscando horarios…';
      try {
        const r = await fetch(`/api/horarios?doctor=${encodeURIComponent(docId)}&fecha=${encodeURIComponent(fecha.value)}`, { headers: { Accept: 'application/json' } });
        const j = await r.json();
        hora.textContent = '';
        const libres = j.horarios.filter((x) => x.libre);
        hora.append(new Option(libres.length ? 'Elige una hora libre' : 'Sin horarios libres ese día', ''));
        libres.forEach((x) => hora.append(new Option(x.hora, x.hora)));
        if (conservar) hora.value = conservar;
        msg.textContent = libres.length ? `${libres.length} horarios libres` : 'Prueba con otra fecha.';
      } catch (e) { msg.textContent = 'No se pudieron cargar los horarios.'; }
    };
    fecha.onchange = () => cargar();
    if (doc) doc.onchange = () => cargar();
    if (d && d.raw.fecha) { fecha.value = d.raw.fecha; cargar(); }
  }

  document.addEventListener('click', (ev) => {
    const nuevo = ev.target.closest('[data-nuevo]');
    if (nuevo && form) { ev.preventDefault(); abrirForm(null); return; }
    const b = ev.target.closest('[data-accion]');
    if (!b) return;
    const d = JSON.parse(b.closest('tr').dataset.fila);
    if (b.dataset.accion === 'ver') abrirVer(d);
    if (b.dataset.accion === 'editar') abrirForm(d);
  });
})();
