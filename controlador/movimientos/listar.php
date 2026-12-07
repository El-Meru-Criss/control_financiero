<?php

require_once __DIR__ . "/../../modelo/Movimientos.php";

$movimiento = new Movimientos();

// Configuración de paginación.
$porPagina = 25;

$totalMovimientos = $movimiento->contar();

$totalPaginas = max(1, (int) ceil($totalMovimientos / $porPagina));

// Página solicitada.
$pagina = isset($_GET["pagina"])
    ? (int) $_GET["pagina"]
    : 1;

// Evitar páginas inexistentes.
$pagina = max(1, min($pagina, $totalPaginas));

// Calcular desplazamiento.
$desplazamiento = ($pagina - 1) * $porPagina;

// Consultar únicamente los registros de esta página.
$movimientos = $movimiento->listar(
    $porPagina,
    $desplazamiento
);

// El saldo sigue considerando todos los movimientos.
$saldo = $movimiento->saldoNegocio();

include __DIR__ . "/../../vista/movimientos/listar.php";
