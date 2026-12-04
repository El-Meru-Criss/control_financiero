<?php

require_once __DIR__ . "/../../modelo/Cuentas.php";

try {

    $cuenta = new Cuentas();
    $cuentas = $cuenta->listar();

    require __DIR__ . "/../../vista/cuentas/listar.php";

} catch (PDOException $e) {
    die("Error al consultar las cuentas.");
}
