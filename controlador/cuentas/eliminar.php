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

    if (!$cuenta->eliminar($id)) {
        die("No se pudo eliminar la cuenta.");
    }

    header("Location: listar.php");
    exit;

} catch (PDOException $e) {
    die("No se puede eliminar esta cuenta porque tiene historial de cortes.");
}
