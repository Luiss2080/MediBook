/* Acceso rápido por rol (solo aparece en desarrollo): rellena el formulario y lo envía. */
(() => {
  const caja = document.querySelector('[data-rapido]');
  const form = document.querySelector('[data-form-ingreso]');
  if (!caja || !form) return;
  caja.querySelectorAll('[data-correo]').forEach((b) => b.addEventListener('click', () => {
    form.elements.email.value = b.dataset.correo;
    form.elements.clave.value = caja.dataset.rapido;
    form.requestSubmit();
  }));
})();
