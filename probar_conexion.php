<?php

require_once "modelo/conexion.php";

$conexion = new Conexion();
$pdo = $conexion->conectar();

echo "Conexión exitosa con MariaDB";