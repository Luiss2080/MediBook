/* Recepción: el paciente elegido arriba viaja en el formulario de reserva. */
(() => {
  const sel = document.getElementById('sel-paciente');
  const campo = document.getElementById('campo-paciente');
  if (sel && campo) sel.addEventListener('change', () => { campo.value = sel.value; });
  if (sel && campo) campo.value = sel.value;
})();
