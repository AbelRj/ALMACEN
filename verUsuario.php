<?php
session_start();
if (!isset($_SESSION['usuario']) || ($_SESSION['rol'] ?? '') !== 'administrador') {
    http_response_code(403);
    exit('Acceso restringido.');
}
session_write_close();

if (!filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]])) {
    http_response_code(404);
    exit('Usuario no encontrado.');
}

include('templates/header.php');

if ($usuarioActual):
    $escapar = static fn ($valor): string => htmlspecialchars((string) ($valor ?? ''), ENT_QUOTES, 'UTF-8');
    $nombre = trim($usuarioActual['nombre_apellido'] ?? '') ?: 'Usuario';
    $partes = preg_split('/\s+/u', $nombre);
    $iniciales = mb_substr($partes[0], 0, 1);
    if (count($partes) > 1) {
        $iniciales .= mb_substr(end($partes), 0, 1);
    }
    $fecha = $usuarioActual['fecha_nacimiento'];
    $nacimiento = $fecha && $fecha !== '0000-00-00' ? date('d-m-Y', strtotime($fecha)) : '—';
    $redes = array_filter(array_map('trim', preg_split('/\R/u', $usuarioActual['redes_sociales'] ?? '')), static fn ($red): bool => $red !== '');
?>
<style>
  .ficha-usuario {
    max-width: 1080px;
    margin-inline: auto;
    padding: .25rem clamp(.25rem, 2.5vw, 1.5rem) 1.5rem;
  }
  .ficha-usuario section,
  .ficha-usuario aside {
    min-width: 0;
  }
  .ficha-usuario-tarjeta {
    border: 1px solid #e1e5ef;
    border-radius: 1rem;
    background-color: #fff;
  }
  .ficha-usuario-identidad {
    border-top: 4px solid #4359a5;
    background-color: #f7f8fc;
  }
  .ficha-usuario-avatar {
    position: relative;
    display: grid;
    place-items: center;
    width: min(100%, 200px);
    aspect-ratio: 1;
    margin: 0 auto 1rem;
    overflow: hidden;
    border: 4px solid #fff;
    border-radius: 0;
    background-color: #e6eafb;
    color: #354783;
    font-size: 2rem;
    font-weight: 600;
  }
  .ficha-usuario-avatar img {
    position: absolute;
    inset: 0;
    display: block;
    width: 100%;
    height: 100%;
    object-fit: contain;
  }
  .ficha-usuario dt {
    color: #505d72;
    font-size: .86rem;
    font-weight: 600;
  }
  .ficha-usuario dd,
  .ficha-usuario h3,
  .ficha-usuario li {
    overflow-wrap: anywhere;
  }
  .ficha-usuario-fabrica {
    white-space: break-spaces;
  }
  .ficha-usuario-contacto a {
    color: #374a8b;
    text-decoration: none;
  }
  .ficha-usuario-contacto a:hover,
  .ficha-usuario-contacto a:focus-visible {
    text-decoration: underline;
  }
</style>
<section class="ficha-usuario">
  <a href="listaUsuarios.php" class="btn btn-outline-secondary btn-sm mb-3"><i class="bi bi-arrow-left me-2" aria-hidden="true"></i>Volver al listado</a>

  <div class="row g-3 g-lg-4 align-items-start">
    <aside class="col-md-4">
      <div class="ficha-usuario-tarjeta ficha-usuario-identidad p-4">
        <div class="ficha-usuario-avatar">
          <?php if (!empty($usuarioActual['foto_mime'])): ?>
            <img src="crudU/foto.php?id=<?= (int) $usuarioActual['id'] ?>" alt="Foto del usuario">
          <?php else: ?>
            <span aria-hidden="true"><?= $escapar(mb_strtoupper($iniciales)) ?></span>
          <?php endif; ?>
        </div>
        <h3 class="h4 mb-1 text-center"><?= $escapar($nombre) ?></h3>
        <p class="text-secondary text-center text-break mb-4"><?= $escapar($usuarioActual['nombre_usuario'] ?: '—') ?></p>
        <dl class="mb-0">
          <div class="border-top py-2 d-flex justify-content-between gap-3">
            <dt>Cargo</dt>
            <dd class="mb-0 text-end"><?= $escapar(ucfirst($usuarioActual['cargo'] ?? '') ?: '—') ?></dd>
          </div>
          <div class="border-top py-2 d-flex justify-content-between gap-3">
            <dt>Fábrica</dt>
            <dd class="mb-0 text-end ficha-usuario-fabrica"><?= $escapar($usuarioActual['nombre_fabrica'] ?: 'SIN ASIGNACIÓN') ?></dd>
          </div>
          <div class="border-top pt-2 d-flex justify-content-between gap-3">
            <dt>Estado</dt>
            <dd class="mb-0 text-end"><?= $escapar(ucfirst($usuarioActual['estado'])) ?></dd>
          </div>
        </dl>
      </div>
    </aside>

    <section class="col-md-8 ficha-usuario-contacto">
      <div class="ficha-usuario-tarjeta p-3 p-lg-4">
        <h3 class="h5 mb-4">Datos de contacto</h3>
        <dl class="row gy-3 mb-0">
          <div class="col-lg-7">
            <dt><i class="bi bi-envelope me-2" aria-hidden="true"></i>Correo electrónico</dt>
            <dd class="mb-0 mt-1"><?= $escapar($usuarioActual['email'] ?: '—') ?></dd>
          </div>
          <div class="col-lg-5">
            <dt><i class="bi bi-telephone me-2" aria-hidden="true"></i>Teléfono</dt>
            <dd class="mb-0 mt-1"><?= $escapar($usuarioActual['telefono'] ?: '—') ?></dd>
          </div>
          <div class="col-12">
            <dt><i class="bi bi-link-45deg me-2" aria-hidden="true"></i>Redes sociales</dt>
            <dd class="mb-0 mt-1">
              <?php if ($redes): ?>
                <ul class="list-unstyled mb-0">
                  <?php foreach ($redes as $red): ?>
                    <li class="py-1">
                      <?php if (filter_var($red, FILTER_VALIDATE_URL) && in_array(strtolower(parse_url($red, PHP_URL_SCHEME)), ['https', 'http'], true)): ?>
                        <a href="<?= $escapar($red) ?>" target="_blank" rel="noopener noreferrer"><?= $escapar($red) ?> <i class="bi bi-box-arrow-up-right small" aria-hidden="true"></i></a>
                      <?php else: ?>
                        <?= $escapar($red) ?>
                      <?php endif; ?>
                    </li>
                  <?php endforeach; ?>
                </ul>
              <?php else: ?>
                —
              <?php endif; ?>
            </dd>
          </div>
          <div class="col-12">
            <div class="border-top pt-3">
              <dt><i class="bi bi-calendar3 me-2" aria-hidden="true"></i>Fecha de nacimiento</dt>
              <dd class="mb-0 mt-1"><?= $escapar($nacimiento) ?></dd>
            </div>
          </div>
        </dl>
      </div>
    </section>
  </div>
</section>
<?php else: ?>
  <p>Usuario no encontrado.</p>
  <a href="listaUsuarios.php" class="btn btn-outline-secondary">Volver al listado</a>
<?php endif; ?>

<?php include('templates/footer.php'); ?>
