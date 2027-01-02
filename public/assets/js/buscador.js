/* Buscador de la web pública (Ctrl K): filtra secciones y preguntas, se recorre con flechas y Escape lo cierra. */
(() => {
  'use strict';
  const caja = document.getElementById('paleta-web');
  if (!caja) return;
  const entrada = caja.querySelector('input'), filas = [...caja.querySelectorAll('[data-buscar]')], vacio = caja.querySelector('[data-buscador-vacio]');
  const plano = (s) => s.toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '');
  let origen = null;
  const visibles = () => filas.filter((f) => !f.hidden).map((f) => f.querySelector('a'));
  const filtrar = () => {
    const q = plano(entrada.value.trim());
    filas.forEach((f) => { f.hidden = !plano(f.dataset.buscar).includes(q); });
    vacio.hidden = visibles().length > 0;
  };
  const abrir = (si) => {
    if (si === !caja.hidden) return;
    if (si) origen = document.activeElement;
    caja.hidden = !si; document.body.classList.toggle('overflow-hidden', si);
    if (si) { entrada.value = ''; filtrar(); entrada.focus(); } else origen?.focus?.();
  };
  document.querySelectorAll('[data-abrir-buscador]').forEach((b) => b.addEventListener('click', () => abrir(true)));
  caja.addEventListener('click', (e) => { if (e.target === caja || e.target.closest('[data-buscador-cerrar], a')) abrir(false); });
  entrada.addEventListener('input', filtrar);
  document.addEventListener('keydown', (e) => {
    if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') { e.preventDefault(); abrir(caja.hidden); return; }
    if (caja.hidden) return;
    const v = visibles(), i = v.indexOf(document.activeElement);
    if (e.key === 'Escape') { e.preventDefault(); e.stopImmediatePropagation(); abrir(false); }
    else if (e.key === 'ArrowDown') { e.preventDefault(); v[Math.min(v.length - 1, i + 1)]?.focus(); }
    else if (e.key === 'ArrowUp') { e.preventDefault(); (i <= 0 ? entrada : v[i - 1]).focus(); }
    else if (e.key === 'Enter' && document.activeElement === entrada) { e.preventDefault(); v[0]?.click(); }
    else if (e.key === 'Tab') { const f = [entrada, caja.querySelector('[data-buscador-cerrar]'), ...v]; const borde = e.shiftKey ? f[0] : f[f.length - 1]; if (document.activeElement === borde) { e.preventDefault(); (e.shiftKey ? f[f.length - 1] : f[0]).focus(); } }
  }, true);
})();
