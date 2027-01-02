/* Web pública: buscador de doctor y horario libre. Elegir un boleto lleva a reservar (con cuenta). */
(() => {
  'use strict';
  const cont = document.getElementById('resultados');
  if (!cont) return;
  const esp = document.getElementById('b-esp'), fecha = document.getElementById('b-fecha');
  const ir = (d, s) => { location.href = `/panel/reservar?doctor=${d.id}&fecha=${s.fecha}&hora=${s.hora}`; };
  const mas = document.getElementById('ver-mas');
  let resto = [];
  mas.addEventListener('click', () => { resto.forEach((d) => cont.append(MBTurnos.tarjeta(d, ir))); mas.hidden = true; });
  async function buscar() {
    mas.hidden = true;
    cont.textContent = '';
    const p = document.createElement('p'); p.className = 'col-span-full py-8 text-center text-ciruela-100'; p.textContent = 'Buscando horarios libres…'; cont.append(p);
    const r = await (await fetch(`/api/buscar?esp=${encodeURIComponent(esp.value)}&fecha=${encodeURIComponent(fecha.value)}`)).json();
    cont.textContent = '';
    if (!r.doctores.length) { p.textContent = 'No hay doctores para esa especialidad.'; cont.append(p); return; }
    r.doctores.slice(0, 6).forEach((d) => cont.append(MBTurnos.tarjeta(d, ir)));
    resto = r.doctores.slice(6);
    mas.hidden = !resto.length;
    mas.textContent = `Ver ${resto.length} doctores más`;
  }
  document.getElementById('buscador').addEventListener('submit', (e) => { e.preventDefault(); buscar(); });
  document.getElementById('b-ir').addEventListener('click', (e) => { e.preventDefault(); buscar(); });
  esp.addEventListener('change', buscar);
  document.querySelectorAll('[data-esp]').forEach((a) => a.addEventListener('click', () => { esp.value = a.dataset.esp; buscar(); }));
  const pedida = new URLSearchParams(location.search).get('esp');
  if (pedida && [...esp.options].some((o) => o.value === pedida)) esp.value = pedida;
  buscar();
})();
