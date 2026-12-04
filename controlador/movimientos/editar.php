<?php

require_once __DIR__ . "/../../modelo/Movimientos.php";

$movimiento = new Movimientos();

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);
    $concepto = trim($_POST["concepto"] ?? "");
    $cantidad = trim($_POST["cantidad"] ?? "");

    if (!$id || $cantidad === "" || !is_numeric($cantidad) || (float)$cantidad == 0) {
        die("Datos inválidos.");
    }

    $concepto = $concepto === "" ? null : $concepto;

    if ($movimiento->actualizar($id, $concepto, $cantidad)) {
        header("Location: listar.php");
        exit;
    }

    die("No se pudo actualizar el movimiento.");
}

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id) {
    die("Identificador inválido.");
}

$registro = $movimiento->obtener($id);

if (!$registro) {
    die("Movimiento no encontrado.");
}

require __DIR__ . "/../../vista/movimientos/editar.php";
