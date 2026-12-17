<?php

require_once __DIR__ . "/../../modelo/Cortes.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../../controlador/cortes/listar.php");
    exit;
}

$id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    header("Location: ../../controlador/cortes/listar.php?error=id");
    exit;
}

try {

    $corte = new Cortes();
    $eliminado = $corte->eliminar($id);

    if ($eliminado) {
        header("Location: ../../controlador/cortes/listar.php?eliminado=1");
    } else {
        header("Location: ../../controlador/cortes/listar.php?error=no_encontrado");
    }

} catch (Throwable $e) {

    header("Location: ../../controlador/cortes/listar.php?error=general");

}

exit;
