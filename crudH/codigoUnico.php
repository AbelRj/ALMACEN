<?php

function conBloqueoCodigos(PDO $conexion, callable $guardar): ?string
{
    if ((int) $conexion->query("SELECT GET_LOCK('ALMACEN.herramientas.codigo', 5)")->fetchColumn() !== 1) {
        return 'No se pudo comprobar el código. Inténtalo nuevamente.';
    }

    try {
        return $guardar();
    } finally {
        $conexion->query("SELECT RELEASE_LOCK('ALMACEN.herramientas.codigo')");
    }
}

function codigoHerramientaEnUso(PDO $conexion, ?string $codigo, ?string $id = null): bool
{
    if ($codigo === null) {
        return false;
    }

    $sql = 'SELECT 1 FROM herramientas WHERE UPPER(TRIM(codigo)) = UPPER(:codigo)';
    $parametros = ['codigo' => $codigo];
    if ($id !== null) {
        $sql .= ' AND id <> :id';
        $parametros['id'] = $id;
    }
    $consulta = $conexion->prepare($sql . ' LIMIT 1');
    $consulta->execute($parametros);
    return $consulta->fetchColumn() !== false;
}
