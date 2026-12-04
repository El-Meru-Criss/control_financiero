<?php

require_once __DIR__ . "/../../modelo/Movimientos.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $concepto = trim($_POST["concepto"] ?? "");
    $cantidad = $_POST["cantidad"] ?? "";

    if (!is_numeric($cantidad) || (float)$cantidad == 0) {

        $error = "Ingresa una cantidad válida diferente de cero.";

    } else {

        try {

            $movimiento = new Movimientos();

            $concepto = ($concepto === "") ? null : $concepto;

            $movimiento->registrar($concepto, $cantidad);

            header("Location: listar.php");
            exit;

        } catch (Throwable $e) {

            $error = "No se pudo registrar el movimiento.";

        }
    }
}

require __DIR__ . "/../../vista/movimientos/formulario.php";
