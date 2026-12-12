<?php

function huellaClaveSesion(string $hash): string
{
    return hash('sha256', $hash);
}

function cargoConAcceso(?string $cargo): bool
{
    return in_array($cargo, ['supervisor', 'administrador'], true);
}

function sesionVigente(PDO $conexion): bool
{
    if (!isset($_SESSION['usuario'], $_SESSION['usuario_id'], $_SESSION['huella_clave'])) {
        return false;
    }

    $consulta = $conexion->prepare('SELECT u.password, p.fabrica_id, p.cargo FROM usuarios u JOIN personal p ON p.id = u.personal_id WHERE u.id = :id');
    $consulta->execute(['id' => $_SESSION['usuario_id']]);
    $cuenta = $consulta->fetch(PDO::FETCH_ASSOC);
    if (!$cuenta || !cargoConAcceso($cuenta['cargo']) || !hash_equals(huellaClaveSesion($cuenta['password']), $_SESSION['huella_clave'])) {
        return false;
    }

    $_SESSION['fabrica_id'] = $cuenta['fabrica_id'];
    $_SESSION['rol'] = $cuenta['cargo'];
    return true;
}

function exigirSesionVigente(PDO $conexion, string $login): void
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }
    if (sesionVigente($conexion)) {
        return;
    }

    $teniaSesion = isset($_SESSION['usuario']);
    $_SESSION = [];
    session_regenerate_id(true);
    if ($teniaSesion) {
        $_SESSION['error_login'] = 'Tu sesión terminó. Vuelve a iniciar sesión.';
    }
    header('Location: ' . $login, true, 303);
    exit();
}
