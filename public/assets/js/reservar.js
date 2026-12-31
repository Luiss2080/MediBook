/* Reserva del panel: tarjetas de doctor, confirmación en ventana y envío. */
(() => {
  'use strict';
  const $ = (s) => document.querySelector(s);
  const cfg = JSON.parse($('#cfg-reserva').textContent);
  const lista = $('#lista-doctores');
  const m = $('#m-reserva');
  const elegir = (d, s) => {
    m.querySelector('[name=doctor_id]').value = d.id;
    m.querySelector('[name=fecha]').value = s.fecha;
    m.querySelector('[name=hora]').value = s.hora;
    m.querySelector('[data-resumen]').textContent = `${d.nombre} · ${d.especialidad} · ${s.fecha.split('-').reverse().join('/')} a las ${s.hora}`;
    MediBookModal.abrir(m);
  };
  fetch('/api/buscar?esp=' + encodeURIComponent(cfg.esp || '')).then((r) => r.json()).then((j) => {
    lista.textContent = '';
    j.doctores.forEach((d) => lista.append(MBTurnos.tarjeta(d, elegir)));
    if (cfg.doctor && cfg.fecha && cfg.hora) {
      const d = j.doctores.find((x) => String(x.id) === String(cfg.doctor));
      if (d) elegir(d, { fecha: cfg.fecha, hora: cfg.hora });
    }
  });
})();
