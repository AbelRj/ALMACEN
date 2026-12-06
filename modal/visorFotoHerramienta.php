<div class="modal fade" id="modalFotoHerramienta" tabindex="-1" aria-label="Foto de la herramienta" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content bg-transparent text-white border-0">
      <div class="modal-header border-0">
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <div class="modal-body text-center">
        <img id="fotoHerramientaAmpliada" class="img-fluid" style="max-height: 70vh; object-fit: contain;" alt="Foto de la herramienta">
      </div>
    </div>
  </div>
</div>

<script>
  const modalFotoHerramienta = document.getElementById('modalFotoHerramienta');
  const fotoHerramientaAmpliada = document.getElementById('fotoHerramientaAmpliada');

  modalFotoHerramienta.addEventListener('show.bs.modal', (evento) => {
    const miniatura = evento.relatedTarget?.querySelector('img');
    if (miniatura) fotoHerramientaAmpliada.src = miniatura.src;
  });

  modalFotoHerramienta.addEventListener('hidden.bs.modal', () => {
    fotoHerramientaAmpliada.removeAttribute('src');
  });
</script>
