<?php

require_once __DIR__ . "/../../modelo/Cuentas.php";

$cuenta = new Cuentas();

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);
    $nombre = trim($_POST["nombre"] ?? "");
    $imagen = trim($_POST["imagen"] ?? "");
    $saldo = trim($_POST["saldo"] ?? "");

    if (!$id || $nombre === "" || $saldo === "" || !is_numeric($saldo) || (float)$saldo < 0) {
        die("Datos inválidos.");
    }

    $imagen = $imagen === "" ? null : $imagen;

    try {

        if ($cuenta->actualizar($id, $nombre, $imagen, $saldo)) {
            header("Location: listar.php");
            exit;
        }

        die("No se pudo actualizar la cuenta.");

    } catch (PDOException $e) {
        die("Error al actualizar la cuenta.");
    }
}

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id) {
    die("Identificador inválido.");
}

$registro = $cuenta->obtener($id);

if (!$registro) {
    die("Cuenta no encontrada.");
}

require __DIR__ . "/../../vista/cuentas/editar.php";
