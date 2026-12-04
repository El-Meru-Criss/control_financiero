<?php

require_once __DIR__ . "/../../modelo/Cortes.php";
require_once __DIR__ . "/../../modelo/Cuentas.php";

$cuentasModelo = new Cuentas();

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $saldos = $_POST["saldos"] ?? [];

    try {

        $corte = new Cortes();
        $corteId = $corte->registrar($saldos);

        header("Location: listar.php");
        exit;

    } catch (Throwable $e) {
        $error = "No se pudo guardar el corte: " . $e->getMessage();
    }
}

$cuentas = $cuentasModelo->listar(true);

require __DIR__ . "/../../vista/cortes/formulario.php";
