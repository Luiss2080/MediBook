/* MediBook · tarjetas de doctor con boletos de horario libre (web pública y reserva del panel). */
(() => {
  'use strict';
  const mk = (tag, cls, txt) => { const e = document.createElement(tag); if (cls) e.className = cls; if (txt !== undefined) e.textContent = txt; return e; };
  const dias = ['dom', 'lun', 'mar', 'mié', 'jue', 'vie', 'sáb'];
  const etiqueta = (f) => { const d = new Date(f + 'T12:00:00'); const hoy = new Date().toISOString().slice(0, 10); return (f === hoy ? 'Hoy' : dias[d.getDay()] + ' ' + d.getDate()); };
  const bs = (n) => 'Bs\u00A0' + n.toLocaleString('es-BO', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
  const iniciales = (n) => n.replace(/^Dra?\.\s+/, '').split(' ').slice(0, 2).map((s) => s[0]).join('').toUpperCase();

  function boleto(d, s, alElegir) {
    const b = mk('button', 'boleto group flex min-w-[4.6rem] flex-col items-center bg-mostaza-100 px-3 py-1.5 text-ciruela-900 transition hover:-translate-y-0.5 hover:bg-mostaza-300');
    b.type = 'button';
    b.append(mk('span', 'text-[10px] font-bold uppercase text-mostaza-700', etiqueta(s.fecha)), mk('span', 'font-display text-base font-extrabold', s.hora));
    b.setAttribute('aria-label', `Reservar con ${d.nombre} el ${s.fecha} a las ${s.hora}`);
    b.addEventListener('click', () => alElegir(d, s));
    return b;
  }

  function tarjeta(d, alElegir) {
    const c = mk('article', 'flex animate-subir flex-col items-center gap-2 overflow-hidden rounded-2xl border border-ciruela-100 bg-white p-4 text-center shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-xl');
    const cab = mk('div', 'flex w-full items-center gap-3 border-b-2 border-dashed border-ciruela-100 pb-3 text-left');
    cab.append(mk('span', 'grid h-14 w-14 shrink-0 place-items-center rounded-full bg-gradient-to-br from-ciruela-500 to-ciruela-800 font-display text-lg font-extrabold text-white ring-4 ring-mostaza-200', iniciales(d.nombre)));
    const quien = mk('div', 'min-w-0');
    quien.append(mk('h3', 'font-display text-base font-extrabold leading-tight', d.nombre), mk('p', 'chip mt-1 bg-jade-100 text-jade-800', d.especialidad));
    cab.append(quien);
    c.append(cab);
    c.append(mk('p', 'text-xs text-slate-600', `${d.consultorio} · ${d.sede} · ${d.anios} años de experiencia`));
    c.append(mk('p', 'text-sm font-bold text-ciruela-800', `${bs(d.precio)} · ${d.duracion} min`));
    const fila = mk('div', 'mt-1 flex flex-wrap justify-center gap-2');
    if (!d.libres.length) fila.append(mk('p', 'text-sm text-slate-600', 'Sin horarios en los próximos 14 días.'));
    d.libres.forEach((s) => fila.append(boleto(d, s, alElegir)));
    c.append(fila);
    const otra = mk('label', 'mt-1 flex items-center gap-2 text-xs font-bold text-ciruela-700');
    const f = mk('input', 'campo !w-auto !py-1 text-xs'); f.type = 'date'; f.min = new Date().toISOString().slice(0, 10); f.setAttribute('aria-label', 'Otra fecha para ' + d.nombre);
    const caja = mk('div', 'mt-1 flex flex-wrap justify-center gap-2');
    f.addEventListener('change', async () => {
      caja.textContent = '';
      const r = await (await fetch(`/api/horarios?doctor=${d.id}&fecha=${f.value}`)).json();
      const libres = r.horarios.filter((x) => x.libre);
      if (!libres.length) caja.append(mk('p', 'text-xs text-slate-600', 'Sin horarios libres ese día.'));
      libres.forEach((x) => caja.append(boleto(d, { fecha: f.value, hora: x.hora }, alElegir)));
    });
    otra.append(document.createTextNode('Otra fecha'), f);
    c.append(otra, caja);
    return c;
  }

  window.MBTurnos = { tarjeta };
})();
