<?php

require_once __DIR__ . "/../../modelo/Cuentas.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    die("Solicitud no permitida.");
}

$id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);

if (!$id) {
    die("Identificador inválido.");
}

try {
    $cuenta = new Cuentas();
    $cuenta->desactivar($id);

    header("Location: listar.php");
    exit;

} catch (PDOException $e) {
    die("No se pudo desactivar la cuenta.");
}
