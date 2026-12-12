<?php

function mensajeValidacionUsuario(string $codigo): string
{
    return match ($codigo) {
        'espacios' => 'La contraseña no puede contener espacios.',
        'requisitosClave' => 'La contraseña debe incluir una mayúscula, una minúscula y un número.',
        'usuarioDuplicado' => 'Este nombre de usuario ya está registrado. Elige otro.',
        'duplicado' => 'Este correo ya está en uso.',
        'invalido' => 'Ingresa un correo electrónico válido.',
        'telefonoU' => 'El teléfono puede tener hasta 32 caracteres.',
        'redesSocialesU' => 'Las redes sociales pueden tener hasta 500 caracteres.',
        'foto' => 'Sube una foto JPG, PNG o WebP de hasta 2 MB.',
        'ocupado' => 'No se pudo comprobar el correo en este momento. Inténtalo nuevamente.',
        'cargo' => 'Selecciona el cargo de la persona.',
        'personal' => 'La ficha ya tiene una cuenta o no está disponible.',
        'personalCorreo' => 'La ficha necesita un correo electrónico válido.',
        'fabrica' => 'La fábrica seleccionada no está disponible. Selecciona otra.',
        default => '',
    };
}

function responderErrorUsuario(string $codigo, ?string $id = null, ?string $mensaje = null): never
{
    if (($_SERVER['HTTP_ACCEPT'] ?? '') === 'application/json') {
        $campo = match ($codigo) {
            'usuarioDuplicado' => 'nombreU',
            'espacios', 'requisitosClave' => 'passwordU',
            'cargo' => 'cargoU',
            'personal', 'personalCorreo' => 'personal_id',
            'fabrica' => 'fabricaU',
            'foto' => 'fotoUsuario',
            'telefonoU', 'redesSocialesU' => $codigo,
            default => 'emailU',
        };
        http_response_code(422);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['mensaje' => $mensaje ?? mensajeValidacionUsuario($codigo), 'campo' => $campo], JSON_THROW_ON_ERROR);
        exit();
    }

    $parametros = ['errorCorreo' => $codigo];
    if ($id !== null) {
        $parametros['id'] = $id;
    }
    header('Location: ../formularioUsuario.php?' . http_build_query($parametros), true, 303);
    exit();
}

function leerFabricaUsuario(mixed $seleccion, PDO $conexion, ?string $id = null): ?int
{
    if ($seleccion === 'sin_asignacion') {
        return null;
    }

    $fabricaId = is_string($seleccion) ? filter_var($seleccion, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) : false;
    if ($fabricaId === false) {
        responderErrorUsuario('fabrica', $id);
    }

    $consulta = $conexion->prepare('SELECT nombre_fabrica FROM fabricas WHERE id = :id');
    $consulta->execute(['id' => $fabricaId]);
    $fabrica = $consulta->fetchColumn();
    if ($fabrica === false || mb_strtolower(trim($fabrica)) === 'persona externa') {
        responderErrorUsuario('fabrica', $id);
    }

    return in_array(mb_strtolower(trim($fabrica)), ['sin asignacion', 'sin asignación'], true) ? null : $fabricaId;
}

function leerContactoUsuario(array $datos, ?string $id = null): array
{
    $contacto = [];
    foreach (['telefono' => ['telefonoU', 32], 'redes_sociales' => ['redesSocialesU', 500]] as $columna => [$campo, $maximo]) {
        if (!array_key_exists($campo, $datos)) {
            continue;
        }
        $valor = $datos[$campo];
        if (!is_string($valor) || mb_strlen(trim($valor)) > $maximo) {
            responderErrorUsuario($campo, $id);
        }
        $valor = trim($valor);
        $contacto[$columna] = $valor === '' ? null : $valor;
    }
    return $contacto;
}

function cumpleRequisitosClaveUsuario(string $clave): bool
{
    return preg_match('/\p{Lu}/u', $clave) === 1
        && preg_match('/\p{Ll}/u', $clave) === 1
        && preg_match('/\p{Nd}/u', $clave) === 1;
}

function guardarUsuarioUnico(
    PDO $conexion,
    callable $guardado,
    string $correo,
    string $nombreUsuario,
    ?string $idUsuario = null
): ?string {
    if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        return 'invalido';
    }

    // Serializa la comprobación de correo y nombre de usuario junto con el guardado.
    $bloqueo = $conexion->query("SELECT GET_LOCK('ALMACEN.usuarios.email', 5)");
    if ((int) $bloqueo->fetchColumn() !== 1) {
        return 'ocupado';
    }

    try {
        $sql = 'SELECT 1 FROM usuarios JOIN personal p ON p.id = usuarios.personal_id WHERE LOWER(TRIM(p.email)) = LOWER(:correo)';
        $parametros = ['correo' => $correo];
        if ($idUsuario !== null) {
            $sql .= ' AND usuarios.id <> :id';
            $parametros['id'] = $idUsuario;
        }

        $consulta = $conexion->prepare($sql . ' LIMIT 1');
        $consulta->execute($parametros);
        if ($consulta->fetchColumn() !== false) {
            return 'duplicado';
        }

        $sql = 'SELECT 1 FROM usuarios WHERE LOWER(TRIM(nombre_usuario)) = LOWER(:nombre)';
        $parametros = ['nombre' => $nombreUsuario];
        if ($idUsuario !== null) {
            $sql .= ' AND usuarios.id <> :id';
            $parametros['id'] = $idUsuario;
        }

        $consulta = $conexion->prepare($sql . ' LIMIT 1');
        $consulta->execute($parametros);
        if ($consulta->fetchColumn() !== false) {
            return 'usuarioDuplicado';
        }

        $guardado();
        return null;
    } finally {
        $conexion->query("SELECT RELEASE_LOCK('ALMACEN.usuarios.email')");
    }
}


function leerCargoPersonal(mixed $cargo, ?string $id = null): string
{
    if (!in_array($cargo, ['supervisor', 'administrador'], true)) {
        responderErrorUsuario('cargo', $id);
    }
    return $cargo;
}