/* Pie público: frase para WhatsApp con ejemplos que rotan, copiar correo, estado «Atendiendo ahora» (hora de Bolivia) y subir. */
(() => {
  'use strict';
  const reducido = matchMedia('(prefers-reduced-motion: reduce)').matches;
  const form = document.getElementById('pie-form');
  if (form) {
    const campo = form.elements.necesito, ej = campo.dataset.ejemplos.split('|');
    let i = 0;
    if (!reducido) setInterval(() => { if (document.activeElement !== campo && !campo.value) { i = (i + 1) % ej.length; campo.placeholder = ej[i] + '…'; } }, 2600);
    form.addEventListener('submit', (e) => {
      e.preventDefault();
      const txt = campo.value.trim() || campo.placeholder.replace('…', '');
      window.open(`https://wa.me/${form.dataset.wa}?text=${encodeURIComponent('Hola, necesito ' + txt)}`, '_blank', 'noopener');
    });
  }
  document.querySelectorAll('[data-copiar]').forEach((b) => b.addEventListener('click', async () => {
    try { await navigator.clipboard.writeText(b.dataset.copiar); b.title = '¡Copiado!'; b.setAttribute('aria-label', 'Correo copiado'); } catch { /* sin permiso */ }
  }));
  const aviso = document.getElementById('cookies');
  if (aviso && !localStorage.getItem('medibook.cookies')) aviso.hidden = false;
  aviso?.querySelector('[data-cookies-ok]').addEventListener('click', () => { localStorage.setItem('medibook.cookies', '1'); aviso.hidden = true; });
  /* Los botones flotantes no tapan el pie: se retiran mientras está a la vista (si el chat no está abierto). */
  const pie = document.getElementById('pie');
  if (pie && 'IntersectionObserver' in window) {
    new IntersectionObserver(([x]) => document.querySelectorAll('[data-flotante]').forEach((f) => f.classList.toggle('flotante-oculto', x.isIntersecting)), { rootMargin: '0px 0px -120px 0px' }).observe(pie);
  }
  document.querySelector('[data-subir]')?.addEventListener('click', () => scrollTo({ top: 0, behavior: reducido ? 'auto' : 'smooth' }));
  const estado = document.getElementById('pie-estado');
  if (estado) {
    const p = Object.fromEntries(new Intl.DateTimeFormat('en-US', { timeZone: 'America/La_Paz', weekday: 'short', hour: 'numeric', minute: 'numeric', hourCycle: 'h23' }).formatToParts(new Date()).map((x) => [x.type, x.value]));
    const m = Number(p.hour) * 60 + Number(p.minute), sab = p.weekday === 'Sat', dom = p.weekday === 'Sun';
    const abierto = !dom && (sab ? m >= 540 && m < 720 : m >= 480 && m < 1080);
    estado.className = 'mt-0.5 flex items-center gap-1.5 text-xs font-extrabold ' + (abierto ? 'text-jade-300' : 'text-mostaza-300');
    estado.innerHTML = `<span class="h-2 w-2 rounded-full ${abierto ? 'bg-jade-400 animate-pulso' : 'bg-mostaza-400'}"></span>${abierto ? 'Atendiendo ahora' : 'Cerrado ahora · reserva y te esperamos'}`;
  }
})();
