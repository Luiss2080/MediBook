/* MediBook · movimiento: cifras que cuentan y mascota que sigue el puntero. Respeta el movimiento reducido. */
(() => {
  'use strict';
  if (matchMedia('(prefers-reduced-motion: reduce)').matches) return;
  const $$ = (s) => [...document.querySelectorAll(s)];

  /* Cuenta desde cero el primer número del texto y termina SIEMPRE en el texto original. */
  function contar(el) {
    const nodo = [...el.childNodes].find((n) => n.nodeType === 3 && /\d/.test(n.textContent))
      || el.querySelector('.monto')?.firstChild;
    if (!nodo) return;
    const original = nodo.textContent;
    const m = original.match(/\d[\d.]*(,\d+)?/);
    if (!m) return;
    const decimales = m[1] ? m[1].length - 1 : 0;
    const meta = Number(m[0].replace(/\./g, '').replace(',', '.'));
    if (!meta) return;
    const inicio = performance.now();
    const paso = (t) => {
      const k = Math.min(1, (t - inicio) / 900);
      const v = meta * (1 - (1 - k) ** 3);
      nodo.textContent = k < 1 ? original.replace(m[0], v.toLocaleString('es-BO', { minimumFractionDigits: decimales, maximumFractionDigits: decimales })) : original;
      if (k < 1) requestAnimationFrame(paso);
    };
    requestAnimationFrame(paso);
    setTimeout(() => { nodo.textContent = original; }, 1500);
  }
  $$('[data-conteo]').forEach(contar);

  /* Los ojos de Turnito siguen el puntero. */
  const ojos = $$('[data-ojos]');
  if (ojos.length) {
    document.addEventListener('pointermove', (e) => {
      ojos.forEach((g) => {
        const r = g.ownerSVGElement.getBoundingClientRect();
        const dx = e.clientX - (r.left + r.width / 2), dy = e.clientY - (r.top + r.height / 2);
        const d = Math.hypot(dx, dy) || 1;
        g.setAttribute('transform', `translate(${(dx / d * 2).toFixed(2)} ${(dy / d * 2).toFixed(2)})`);
      });
    }, { passive: true });
  }
})();
