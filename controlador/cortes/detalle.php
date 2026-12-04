<?php

require_once __DIR__ . "/../../modelo/Cortes.php";

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id) {
    die("Identificador inválido.");
}

$corteModelo = new Cortes();

$corte = $corteModelo->obtener($id);

if (!$corte) {
    die("Corte no encontrado.");
}

$detalles = $corteModelo->obtenerDetalle($id);

require __DIR__ . "/../../vista/cortes/detalle.php";
