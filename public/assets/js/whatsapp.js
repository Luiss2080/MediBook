/* Ventana de WhatsApp: elegir consulta, editar el borrador y abrir wa.me. Escape o clic afuera la cierran. */
(() => {
  'use strict';
  const raiz = document.getElementById('wa');
  if (!raiz) return;
  const $ = (s) => raiz.querySelector(s);
  const boton = $('#wa-boton'), ventana = $('#wa-ventana'), campo = $('#wa-mensaje'), previa = $('#wa-previa');
  const enviar = raiz.querySelector('form button[type=submit]');
  const consultas = [...raiz.querySelectorAll('[data-wa-consulta]')];

  const pintar = () => {
    const t = campo.value.trim();
    previa.hidden = !t;
    $('[data-wa-texto]').textContent = t;
    enviar.disabled = !t;
    consultas.forEach((c) => c.setAttribute('aria-pressed', String(c.dataset.waConsulta === campo.value)));
  };
  const alternar = (abrir) => {
    ventana.hidden = !abrir;
    boton.setAttribute('aria-expanded', String(abrir));
    if (abrir) campo.focus({ preventScroll: true });
  };

  boton.addEventListener('click', () => alternar(ventana.hidden));
  $('[data-wa-cerrar]').addEventListener('click', () => { alternar(false); boton.focus(); });
  consultas.forEach((c) => c.addEventListener('click', () => { campo.value = c.dataset.waConsulta; pintar(); campo.focus(); }));
  campo.addEventListener('input', pintar);
  $('form').addEventListener('submit', (e) => {
    e.preventDefault();
    const t = campo.value.trim();
    if (t) window.open('https://wa.me/' + raiz.dataset.numero + '?text=' + encodeURIComponent(t), '_blank', 'noopener');
  });
  document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && !ventana.hidden) { alternar(false); boton.focus(); } });
  document.addEventListener('pointerdown', (e) => { if (!ventana.hidden && !raiz.contains(e.target)) alternar(false); });
})();
