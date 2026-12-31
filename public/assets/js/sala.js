/* La sala de turnos se refresca sola cada minuto, salvo que haya una ventana abierta. */
setTimeout(() => { if (!document.querySelector('[data-ventana]:not([hidden])')) location.reload(); }, 60000);
