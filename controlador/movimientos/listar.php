<?php

require_once __DIR__ . "/../../modelo/Movimientos.php";

$movimiento = new Movimientos();

$movimientos = $movimiento->listar();
$saldo = $movimiento->saldoNegocio();

include __DIR__ . "/../../vista/movimientos/listar.php";
