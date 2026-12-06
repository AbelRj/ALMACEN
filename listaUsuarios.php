<?php
include('templates/header.php');
include('bd.php');


?>
<div class="table-responsive" id="contenedorUsuarios" style="visibility: hidden;">
  <table id="tablaUsuarios" class="table table-striped table-bordered nowrap" style="width:100%">
    <thead class="table-dark text-center">
      <tr>
        <th>Nombre</th>
        <th class="col-foto" data-dt-order="disable">Foto</th>
        <th>Usuario</th>
        <th>Rol</th>
        <th>Fábrica</th>
        <th>Estado</th>
        <th data-dt-order="disable">Acciones</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($usuarios as $usuario): ?>
        <tr>
          <td><?= htmlspecialchars($usuario['nombre_apellido'] ?: '---', ENT_QUOTES, 'UTF-8'); ?></td>
          <td>
            <div class="border rounded bg-light overflow-hidden mx-auto" style="width: 44px; height: 44px;">
              <?php if (!empty($usuario['foto_mime'])): ?>
                <button type="button" class="d-block w-100 h-100 border-0 p-0 bg-transparent"
                  data-bs-toggle="modal" data-bs-target="#modalFotoUsuario"
                  aria-label="Ver foto de <?= htmlspecialchars($usuario['nombre_apellido'] ?? 'este usuario', ENT_QUOTES, 'UTF-8') ?>">
                  <img src="crudU/foto.php?id=<?= (int) $usuario['id'] ?>" class="d-block w-100 h-100"
                    style="object-fit: contain;" width="44" height="44" loading="lazy" decoding="async" alt="Foto del usuario">
                </button>
              <?php endif; ?>
            </div>
          </td>
          <td><?= htmlspecialchars($usuario['nombre_usuario'] ?: '---', ENT_QUOTES, 'UTF-8'); ?></td>
          <td><?= htmlspecialchars($usuario['rol'] ?: '---', ENT_QUOTES, 'UTF-8'); ?></td>
          <td><span style="white-space: break-spaces; overflow-wrap: anywhere;"><?= htmlspecialchars($usuario['nombre_fabrica'] ?: '---', ENT_QUOTES, 'UTF-8'); ?></span></td>

          <td><?= $usuario['estado'] === 'activo' ? 'Activo' : 'Inactivo' ?></td>
          <td>
            <a href="formularioUsuario.php?id=<?= $usuario['id']; ?>" class="btn btn-dark">
              <i class="bi bi-pencil"></i>
            </a>
            <a href="verUsuario.php?id=<?= (int) $usuario['id'] ?>" class="btn btn-light" aria-label="Ver usuario" title="Ver usuario">
              <i class="bi bi-eye" aria-hidden="true"></i>
            </a>
            <!-- Botón eliminar con modal -->
            <button type="button" class="btn btn-danger btnEliminar"
              data-id="<?= $usuario['id']; ?>"
              data-nombre="<?= htmlspecialchars($usuario['nombre_usuario'], ENT_QUOTES, 'UTF-8'); ?>"
              data-url="crudU/eliminarU.php">
              <i class="bi bi-trash3"></i>
            </button>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>


<div class="modal fade" id="modalFotoUsuario" tabindex="-1" aria-label="Foto del usuario" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content bg-transparent text-white border-0">
      <div class="modal-header border-0">
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <div class="modal-body text-center">
        <img id="fotoUsuarioAmpliada" class="img-fluid" style="max-height: 70vh; object-fit: contain;" alt="Foto del usuario">
      </div>
    </div>
  </div>
</div>

<script>
  const modalFotoUsuario = document.getElementById('modalFotoUsuario');
  const fotoUsuarioAmpliada = document.getElementById('fotoUsuarioAmpliada');

  modalFotoUsuario.addEventListener('show.bs.modal', (evento) => {
    const miniatura = evento.relatedTarget?.querySelector('img');
    if (miniatura) fotoUsuarioAmpliada.src = miniatura.src;
  });

  modalFotoUsuario.addEventListener('hidden.bs.modal', () => {
    fotoUsuarioAmpliada.removeAttribute('src');
  });
</script>

<?php include('templates/footer.php'); ?>