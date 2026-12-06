<?php

function leerFotoHerramienta(?array $archivo): ?array
{
    if ($archivo === null || ($archivo['error'] ?? null) === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    if (($archivo['error'] ?? null) !== UPLOAD_ERR_OK || !is_string($archivo['tmp_name'] ?? null)
        || !is_uploaded_file($archivo['tmp_name']) || $archivo['size'] > 2 * 1024 * 1024) {
        throw new InvalidArgumentException('Sube una foto de hasta 2 MB.');
    }

    $imagen = @getimagesize($archivo['tmp_name']);
    $mime = $imagen['mime'] ?? '';
    if (!in_array($mime, ['image/jpeg', 'image/png', 'image/webp'], true)) {
        throw new InvalidArgumentException('La foto debe ser JPG, PNG o WebP.');
    }

    $contenido = file_get_contents($archivo['tmp_name']);
    if ($contenido === false || $contenido === '') {
        throw new InvalidArgumentException('No se pudo leer la foto.');
    }

    return ['mime' => $mime, 'contenido' => $contenido];
}

function insertarFotoHerramienta(PDO $conexion, array $foto): int
{
    $insertar = $conexion->prepare('INSERT INTO fotos_herramientas (mime, contenido) VALUES (:mime, :contenido)');
    $insertar->bindValue(':mime', $foto['mime']);
    $insertar->bindValue(':contenido', $foto['contenido'], PDO::PARAM_LOB);
    $insertar->execute();
    return (int) $conexion->lastInsertId();
}

function actualizarFotoHerramientaExclusiva(PDO $conexion, int $fotoId, string $herramientaId, array $foto): bool
{
    $otrasHerramientas = $conexion->prepare('SELECT EXISTS (SELECT 1 FROM herramientas WHERE foto_id = :foto AND id <> :herramienta) OR EXISTS (SELECT 1 FROM eliminados_herramientas WHERE foto_id = :foto_retirada)');
    $otrasHerramientas->execute(['foto' => $fotoId, 'herramienta' => $herramientaId, 'foto_retirada' => $fotoId]);
    if ((int) $otrasHerramientas->fetchColumn() === 1) {
        return false;
    }

    $actualizar = $conexion->prepare('UPDATE fotos_herramientas SET mime = :mime, contenido = :contenido WHERE id = :id');
    $actualizar->bindValue(':mime', $foto['mime']);
    $actualizar->bindValue(':contenido', $foto['contenido'], PDO::PARAM_LOB);
    $actualizar->bindValue(':id', $fotoId, PDO::PARAM_INT);
    $actualizar->execute();
    return true;
}

function borrarFotoHerramientaSinUso(PDO $conexion, int $fotoId): void
{
    $borrar = $conexion->prepare('DELETE FROM fotos_herramientas WHERE id = :foto AND NOT EXISTS (SELECT 1 FROM herramientas WHERE foto_id = :referencia) AND NOT EXISTS (SELECT 1 FROM eliminados_herramientas WHERE foto_id = :referencia_retirada)');
    $borrar->execute(['foto' => $fotoId, 'referencia' => $fotoId, 'referencia_retirada' => $fotoId]);
}
