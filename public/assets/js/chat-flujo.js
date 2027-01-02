/* Pedido guiado de Turnito: especialidad, momento y nombre, con resumen editable que pasa a WhatsApp. */
(() => {
  'use strict';
  window.MBFlujo = ({ msgs, burbuja, especialidades, numero }) => {
    const bajar = () => { msgs.scrollTop = msgs.scrollHeight; };
    const caja = () => { const d = document.createElement('div'); d.dataset.flujo = ''; d.className = 'flex flex-wrap gap-1.5 animate-subir'; msgs.append(d); return d; };
    const opciones = (lista, elegir) => {
      const c = caja();
      lista.forEach(([texto, valor]) => {
        const b = document.createElement('button');
        b.type = 'button'; b.textContent = texto;
        b.className = 'rounded-full border-2 border-mostaza-400 bg-mostaza-50 px-3 py-1.5 text-xs font-extrabold text-ciruela-900 hover:bg-mostaza-200';
        b.addEventListener('click', () => { c.remove(); burbuja('yo', texto); elegir(valor); });
        c.append(b);
      });
      bajar();
    };
    const tarjeta = (texto) => {
      const c = caja(); c.className = 'space-y-2 rounded-2xl bg-white p-3 shadow-sm ring-1 ring-jade-200 animate-subir';
      const t = document.createElement('textarea');
      t.rows = 4; t.className = 'campo !text-sm'; t.setAttribute('aria-label', 'Resumen de tu pedido');
      t.value = texto;
      const a = document.createElement('a');
      a.className = 'flex items-center justify-center gap-2 rounded-full bg-[#25D366] px-4 py-2 text-xs font-extrabold text-ciruela-950';
      a.target = '_blank'; a.rel = 'noopener noreferrer'; a.textContent = 'Enviar a recepción por WhatsApp';
      const enlazar = () => { sessionStorage.setItem('mb-pedido', t.value); a.href = `https://wa.me/${numero}?text=${encodeURIComponent(t.value)}`; };
      t.addEventListener('input', enlazar); enlazar();
      c.append(t, a); bajar();
    };
    const resumen = (p) => {
      burbuja('bot', 'Este es tu pedido. Cámbialo si quieres y envíalo a recepción.');
      tarjeta(`Hola, quiero una cita de ${p.esp}.\nPrefiero: ${p.momento}.\nNombre: ${p.nombre}.`);
    };
    return {
      restaurar() { const t = sessionStorage.getItem('mb-pedido'); if (t) tarjeta(t); },
      empezar() {
        sessionStorage.removeItem('mb-pedido');
        msgs.querySelectorAll('[data-flujo]').forEach((x) => x.remove());
        const p = {};
        burbuja('bot', 'Armemos tu pedido en tres pasos. ¿Qué especialidad buscas?');
        opciones(especialidades.map((e) => [`${e.n} · ${e.x}`, e.n]), (esp) => {
          p.esp = esp;
          burbuja('bot', '¿En qué momento te queda mejor?');
          opciones([['Por la mañana', 'por la mañana'], ['Por la tarde', 'por la tarde'], ['Sábado', 'un sábado en la mañana']], (m) => {
            p.momento = m;
            burbuja('bot', '¿A nombre de quién? Escríbelo abajo.');
            this.espera = (nombre) => { this.espera = null; p.nombre = nombre; burbuja('yo', nombre); resumen(p); };
          });
        });
      },
      espera: null,
    };
  };
})();
