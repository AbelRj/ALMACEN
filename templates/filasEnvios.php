      <?php foreach ($movimientos as $mov): ?>
        <tr>
          <td><?= htmlspecialchars($mov['nombre_herramienta'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
          <td class="text-wrap text-break"><?= htmlspecialchars(($mov['codigo'] ?? '') !== '' ? $mov['codigo'] : '—', ENT_QUOTES, 'UTF-8') ?></td>
          <td class="text-wrap text-break"><?= htmlspecialchars(($mov['talla'] ?? '') !== '' ? $mov['talla'] : '—', ENT_QUOTES, 'UTF-8') ?></td>
          <td><?= htmlspecialchars(etiquetaEstadoHerramienta($mov['estado'] ?? '---'), ENT_QUOTES, 'UTF-8'); ?></td>
          <td><?= htmlspecialchars($mov['origen_nombre'] ?? '---', ENT_QUOTES, 'UTF-8'); ?></td>
          <td>
            <?php
              $nombreDestino = strtolower($mov['destino_nombre'] ?? '');
              if ($nombreDestino === 'persona externa' && !empty($mov['persona_destino'])) {
                  echo htmlspecialchars($mov['persona_destino'], ENT_QUOTES, 'UTF-8');
              } else {
                  echo htmlspecialchars($mov['destino_nombre'] ?? '---', ENT_QUOTES, 'UTF-8');
              }
            ?>
          </td>

          <td><?= htmlspecialchars($mov['fecha_envio'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
          <td><?= htmlspecialchars($mov['proceso'] ?? '---', ENT_QUOTES, 'UTF-8'); ?></td>
          <?php if ($puedeCancelarEnvio): ?>
          <td>
            <button type="button" class="btn btn-danger btnEliminarMovimiento btnEliminar"
              data-id="<?= $mov['id']; ?>"
              data-nombre="el proceso de envio de <?= htmlspecialchars($mov['nombre_herramienta'], ENT_QUOTES, 'UTF-8'); ?>"
              data-url="crudM/eliminarM.php" aria-label="Cancelar envío" title="Cancelar envío">
              <i class="bi bi-trash3"></i>
            </button>
          </td>
          <?php endif; ?>
        </tr>
      <?php endforeach; ?>
