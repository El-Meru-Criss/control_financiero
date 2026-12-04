<?php

require_once __DIR__ . "/conexion.php";

class Movimientos {

    private $conexion;

    public function __construct() {
        $db = new Conexion();
        $this->conexion = $db->conectar();
    }

    public function registrar($concepto, $cantidad) {

        $sql = "INSERT INTO movimientos (concepto, cantidad)
                VALUES (:concepto, :cantidad)";

        $consulta = $this->conexion->prepare($sql);
        $consulta->bindValue(":concepto", $concepto);
        $consulta->bindValue(":cantidad", $cantidad);

        return $consulta->execute();
    }

    public function listar() {

        $sql = "SELECT * FROM movimientos ORDER BY fecha DESC, id DESC";

        return $this->conexion->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtener($id) {

        $sql = "SELECT * FROM movimientos WHERE id = :id";

        $consulta = $this->conexion->prepare($sql);
        $consulta->bindValue(":id", $id, PDO::PARAM_INT);
        $consulta->execute();

        return $consulta->fetch(PDO::FETCH_ASSOC);
    }

    public function actualizar($id, $concepto, $cantidad) {

        $sql = "UPDATE movimientos
                SET concepto = :concepto, cantidad = :cantidad
                WHERE id = :id";

        $consulta = $this->conexion->prepare($sql);
        $consulta->bindValue(":concepto", $concepto);
        $consulta->bindValue(":cantidad", $cantidad);
        $consulta->bindValue(":id", $id, PDO::PARAM_INT);

        return $consulta->execute();
    }

    public function eliminar($id) {

        $sql = "DELETE FROM movimientos WHERE id = :id";

        $consulta = $this->conexion->prepare($sql);
        $consulta->bindValue(":id", $id, PDO::PARAM_INT);

        return $consulta->execute();
    }

    public function saldoNegocio() {

        $sql = "SELECT COALESCE(SUM(cantidad), 0)
                FROM movimientos";

        return $this->conexion->query($sql)->fetchColumn();
    }
}
