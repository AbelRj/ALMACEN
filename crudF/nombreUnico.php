<?php

function guardarFabricaUnica(PDO $conexion, PDOStatement $guardado, string $nombre, ?string $id = null): ?string
{
    if ((int) $conexion->query("SELECT GET_LOCK('ALMACEN.fabricas.nombre', 5)")->fetchColumn() !== 1) {
        return 'No se pudo comprobar el nombre. Inténtalo nuevamente.';
    }

    try {
        $sql = 'SELECT 1 FROM fabricas WHERE LOWER(TRIM(nombre_fabrica)) = LOWER(:nombre)';
        $parametros = ['nombre' => $nombre];
        if ($id !== null) {
            $sql .= ' AND id <> :id';
            $parametros['id'] = $id;
        }

        $consulta = $conexion->prepare($sql . ' LIMIT 1');
        $consulta->execute($parametros);
        if ($consulta->fetchColumn() !== false) {
            return 'Este nombre de fábrica ya está en uso.';
        }

        return $guardado->execute() ? null : 'No se pudo guardar la fábrica.';
    } finally {
        $conexion->query("SELECT RELEASE_LOCK('ALMACEN.fabricas.nombre')");
    }
}

function volverAlFormularioFabrica(string $mensaje, ?string $id = null): never
{
    session_start();
    $_SESSION['error_formulario_fabrica'] = [
        'id' => $id,
        'mensaje' => $mensaje,
        'nombre' => $_POST['nombreF'] ?? '',
        'lugar' => $_POST['lugarF'] ?? '',
    ];
    $destino = '../formularioFabrica.php';
    if ($id !== null) {
        $destino .= '?' . http_build_query(['id' => $id]);
    }
    header('Location: ' . $destino, true, 303);
    exit();
}
