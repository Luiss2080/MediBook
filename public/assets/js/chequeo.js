/* «Arma tu chequeo»: el total lo calcula el servidor con los precios vigentes. */
(() => {
  'use strict';
  const caja = document.getElementById('chequeo-caja');
  if (!caja) return;
  const $ = (id) => document.getElementById(id);
  const marcas = [...caja.querySelectorAll('input[type=checkbox]')];
  const planes = [...caja.querySelectorAll('[data-plan]')];
  const bs = (n) => 'Bs\u00A0' + n.toLocaleString('es-BO', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
  let turno = 0;

  async function cotizar() {
    const ids = marcas.filter((m) => m.checked).map((m) => m.value);
    const yo = ++turno;
    const r = await (await fetch('/api/chequeo?ids=' + ids.join(','), { headers: { Accept: 'application/json' } })).json();
    if (yo !== turno) return;
    const lista = $('chq-items');
    lista.textContent = '';
    r.items.forEach((i) => {
      const li = document.createElement('li');
      li.className = 'flex justify-between gap-3 animate-subir';
      const a = document.createElement('span'); a.textContent = i.nombre; a.className = 'font-bold';
      const b = document.createElement('span'); b.textContent = bs(i.precio); b.className = 'monto';
      li.append(a, b); lista.append(li);
    });
    if (!r.items.length) {
      const li = document.createElement('li');
      li.className = 'text-center text-slate-600'; li.textContent = 'Marca una consulta para ver el total.'; lista.append(li);
    }
    $('chq-sub').textContent = bs(r.subtotal);
    $('chq-pct').textContent = r.pct;
    $('chq-desc').textContent = (r.descuento ? '−' : '') + bs(r.descuento);
    $('chq-total').textContent = bs(r.total);
    $('chq-min').textContent = r.minutos + ' min de consulta';
    const wa = $('chq-wa');
    wa.setAttribute('aria-disabled', String(!r.items.length));
    const texto = `Hola, quiero el chequeo de ${r.items.map((i) => i.nombre).join(', ')} (total referencial ${bs(r.total)}).`;
    wa.href = 'https://wa.me/' + caja.dataset.wa + '?text=' + encodeURIComponent(texto);
  }

  marcas.forEach((m) => m.addEventListener('change', () => { planes.forEach((p) => p.setAttribute('aria-pressed', 'false')); cotizar(); }));
  planes.forEach((p) => p.addEventListener('click', () => {
    const ids = p.dataset.plan.split(',');
    marcas.forEach((m) => { m.checked = ids.includes(m.value); });
    planes.forEach((o) => o.setAttribute('aria-pressed', String(o === p)));
    cotizar();
  }));
})();
