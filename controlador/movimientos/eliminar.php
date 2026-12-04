<?php

require_once __DIR__ . "/../../modelo/Movimientos.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    die("Solicitud no permitida.");
}

$id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);

if (!$id) {
    die("Identificador inválido.");
}

try {

    $movimiento = new Movimientos();

    if ($movimiento->eliminar($id)) {
        header("Location: listar.php");
        exit;
    }

    die("No se pudo eliminar el movimiento.");

} catch (PDOException $e) {
    die("Error al eliminar el movimiento.");
}
