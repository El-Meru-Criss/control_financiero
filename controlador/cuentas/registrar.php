<?php

require_once __DIR__ . "/../../modelo/Cuentas.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nombre = trim($_POST["nombre"] ?? "");
    $imagen = trim($_POST["imagen"] ?? "");
    $saldo = trim($_POST["saldo"] ?? "");

    if ($nombre === "" || $saldo === "" || !is_numeric($saldo)) {
        die("Datos inválidos.");
    }

    if ((float) $saldo < 0) {
        die("El saldo inicial no puede ser negativo.");
    }

    $imagen = $imagen === "" ? null : $imagen;

    try {

        $cuenta = new Cuentas();

        if ($cuenta->registrar($nombre, $imagen, $saldo)) {
            header("Location: listar.php");
            exit;
        }

        die("No se pudo registrar la cuenta.");

    } catch (PDOException $e) {
        die("Error al registrar la cuenta.");
    }
}

require __DIR__ . "/../../vista/cuentas/formulario.php";
