<?php

require_once __DIR__ . "/../../modelo/Cortes.php";

try {

    $corte = new Cortes();
    $cortes = $corte->listar();

    require __DIR__ . "/../../vista/cortes/listar.php";

} catch (PDOException $e) {
    die("Error al consultar los cortes.");
}
