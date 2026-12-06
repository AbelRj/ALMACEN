const modalEstadoHerramienta = document.getElementById('modalEstadoHerramienta');
const formEstadoHerramienta = document.getElementById('formEstadoHerramienta');
const errorEstadoHerramienta = document.getElementById('errorEstadoHerramienta');
const guardarEstadoHerramienta = formEstadoHerramienta.querySelector('button[type="submit"]');
const resumenHistorialEstado = document.getElementById('resumenHistorialEstado');
const tablaHistorialEstado = document.getElementById('tablaHistorialEstado');
let solicitudHistorialEstado;

function etiquetaEstadoHerramienta(valor) {
  return valor === 'operativa' ? 'Operativa' : (valor === 'inoperativa' ? 'Inoperativa' : valor);
}

modalEstadoHerramienta.addEventListener('show.bs.modal', async (evento) => {
  const origen = evento.relatedTarget;
  formEstadoHerramienta.elements.id.value = origen.dataset.herramienta;
  formEstadoHerramienta.elements.estado.value = origen.dataset.estado;
  document.getElementById('nombreEstadoHerramienta').textContent = origen.dataset.nombre;
  errorEstadoHerramienta.hidden = true;

  if (!resumenHistorialEstado) return;

  solicitudHistorialEstado?.abort();
  const solicitud = new AbortController();
  solicitudHistorialEstado = solicitud;
  const filas = tablaHistorialEstado.tBodies[0];
  filas.replaceChildren();
  tablaHistorialEstado.hidden = true;
  resumenHistorialEstado.textContent = 'Cargando historial…';

  try {
    const respuesta = await fetch('crudH/estado.php?id=' + encodeURIComponent(origen.dataset.herramienta), { signal: solicitud.signal });
    if (!respuesta.ok) throw new Error();
    const historial = await respuesta.json();
    if (solicitud.signal.aborted) return;
    resumenHistorialEstado.textContent = historial.fallas === 1
      ? '1 falla registrada'
      : historial.fallas + ' fallas registradas';
    for (const cambio of historial.cambios) {
      const fila = filas.insertRow();
      fila.insertCell().textContent = cambio.fecha;
      fila.insertCell().textContent = etiquetaEstadoHerramienta(cambio.estado_anterior);
      fila.insertCell().textContent = etiquetaEstadoHerramienta(cambio.estado_nuevo);
    }
    tablaHistorialEstado.hidden = historial.cambios.length === 0;
  } catch {
    if (!solicitud.signal.aborted) resumenHistorialEstado.textContent = 'No se pudo cargar el historial.';
  }
});

modalEstadoHerramienta.addEventListener('hide.bs.modal', (evento) => {
  if (guardarEstadoHerramienta.disabled) {
    evento.preventDefault();
    return;
  }
  solicitudHistorialEstado?.abort();
});

formEstadoHerramienta.addEventListener('submit', async (evento) => {
  evento.preventDefault();
  if (guardarEstadoHerramienta.disabled) return;
  guardarEstadoHerramienta.disabled = true;
  errorEstadoHerramienta.hidden = true;

  try {
    const respuesta = await fetch('crudH/estado.php', { method: 'POST', body: new FormData(formEstadoHerramienta) });
    const resultado = await respuesta.json();
    if (!respuesta.ok) throw new Error(resultado.mensaje);
    window.location.reload();
  } catch (error) {
    errorEstadoHerramienta.textContent = error.message || 'No se pudo guardar el estado.';
    errorEstadoHerramienta.hidden = false;
    guardarEstadoHerramienta.disabled = false;
  }
});
