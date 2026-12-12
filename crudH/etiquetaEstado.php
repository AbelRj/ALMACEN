<?php

function etiquetaEstadoHerramienta(string $estado): string
{
    return match ($estado) {
        'operativa' => 'Operativa',
        'inoperativa' => 'Inoperativa',
        default => $estado,
    };
}
