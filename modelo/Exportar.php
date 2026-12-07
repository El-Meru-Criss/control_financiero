
<?php

require_once __DIR__ . "/conexion.php";

class Exportar {

    private $conexion;

    public function __construct() {
        $this->conexion = (new Conexion())->conectar();
    }

    public function obtenerMovimientos() {

        $sql = "SELECT concepto, cantidad, fecha
                FROM movimientos
                ORDER BY fecha ASC, id ASC";

        $consulta = $this->conexion->query($sql);

        return $consulta->fetchAll(PDO::FETCH_ASSOC);
    }
}
