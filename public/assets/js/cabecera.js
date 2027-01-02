/* Cabecera pública: mega menú con grupos desplegables y cajón móvil con acordeones. */
(() => {
  'use strict';
  const $$ = (s, r = document) => [...r.querySelectorAll(s)];
  const botones = $$('[data-grupo]');
  const panel = (b) => document.getElementById(b.getAttribute('aria-controls'));
  const cerrar = () => botones.forEach((b) => { b.setAttribute('aria-expanded', 'false'); panel(b).hidden = true; });
  botones.forEach((b) => b.addEventListener('click', (e) => {
    e.stopPropagation();
    const abrir = b.getAttribute('aria-expanded') !== 'true';
    cerrar();
    if (abrir) {
      b.setAttribute('aria-expanded', 'true'); panel(b).hidden = false;
      const r = b.getBoundingClientRect();
      panel(b).querySelector('[data-flecha]').style.left = `${r.left + r.width / 2 - panel(b).getBoundingClientRect().left}px`;
    }
  }));
  /* Vista previa: sigue al ítem señalado con el ratón o con el teclado. */
  $$('[data-prev-t]').forEach((a) => {
    const ver = () => {
      const p = a.closest('[role=region]').querySelector('[data-previa]');
      p.querySelector('[data-previa-t]').textContent = a.dataset.prevT;
      p.querySelector('[data-previa-d]').textContent = a.dataset.prevD;
      p.querySelector('[data-previa-x]').textContent = a.dataset.prevX;
      p.querySelector('[data-previa-a]').href = a.href;
    };
    a.addEventListener('mouseenter', ver); a.addEventListener('focus', ver);
  });
  document.addEventListener('click', (e) => { if (!e.target.closest('#cabecera')) cerrar(); });
  document.addEventListener('keydown', (e) => { if (e.key === 'Escape') { cerrar(); cajon(false); } });
  $$('#cabecera a').forEach((a) => a.addEventListener('click', cerrar));

  const caj = document.getElementById('cajon');
  const abrirBtn = document.querySelector('[data-menu-publico]');
  const cuenta = document.getElementById('cuenta');
  document.addEventListener('click', (e) => { if (cuenta && !cuenta.contains(e.target)) cuenta.open = false; });
  document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && cuenta) cuenta.open = false; });
  /* Foco atrapado dentro del menú móvil. */
  caj?.addEventListener('keydown', (e) => {
    if (e.key !== 'Tab') return;
    const f = $$('a,button', caj).filter((x) => x.offsetParent);
    const borde = e.shiftKey ? f[0] : f[f.length - 1];
    if (document.activeElement === borde) { e.preventDefault(); (e.shiftKey ? f[f.length - 1] : f[0]).focus(); }
  });
  $$('#cajon [data-abrir-buscador]').forEach((b) => b.addEventListener('click', () => cajon(false)));
  function cajon(abrir) {
    if (!caj) return;
    caj.hidden = !abrir; abrirBtn.setAttribute('aria-expanded', String(abrir));
    document.body.classList.toggle('overflow-hidden', abrir);
    if (abrir) caj.querySelector('[data-cajon-cerrar]').focus();
  }
  abrirBtn?.addEventListener('click', () => cajon(true));
  $$('[data-cajon-cerrar]').forEach((b) => b.addEventListener('click', () => cajon(false)));
  $$('#cajon a').forEach((a) => a.addEventListener('click', () => cajon(false)));
  $$('[data-acordeon]').forEach((b) => b.addEventListener('click', () => {
    const ab = b.getAttribute('aria-expanded') !== 'true';
    $$('[data-acordeon]').forEach((o) => { o.setAttribute('aria-expanded', 'false'); document.getElementById(o.dataset.acordeon).hidden = true; });
    b.setAttribute('aria-expanded', String(ab)); document.getElementById(b.dataset.acordeon).hidden = !ab;
  }));
})();
