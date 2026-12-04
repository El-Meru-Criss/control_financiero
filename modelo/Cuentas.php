<?php

require_once __DIR__ . "/conexion.php";

class Cuentas {

    private $conexion;

    public function __construct() {
        $db = new Conexion();
        $this->conexion = $db->conectar();
    }

    public function registrar($nombre, $imagen, $saldo) {

        $sql = "INSERT INTO cuentas (nombre, imagen, saldo)
                VALUES (:nombre, :imagen, :saldo)";

        $consulta = $this->conexion->prepare($sql);

        $consulta->bindValue(":nombre", $nombre);
        $consulta->bindValue(":imagen", $imagen);
        $consulta->bindValue(":saldo", $saldo);

        return $consulta->execute();
    }

    public function listar($soloActivas = false) {

        $sql = "SELECT * FROM cuentas";

        if ($soloActivas) {
            $sql .= " WHERE activa = TRUE";
        }

        $sql .= " ORDER BY nombre ASC";

        return $this->conexion->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtener($id) {

        $sql = "SELECT * FROM cuentas WHERE id = :id";

        $consulta = $this->conexion->prepare($sql);
        $consulta->bindValue(":id", $id, PDO::PARAM_INT);
        $consulta->execute();

        return $consulta->fetch(PDO::FETCH_ASSOC);
    }

    public function actualizar($id, $nombre, $imagen, $saldo) {

        $sql = "UPDATE cuentas
                SET nombre = :nombre,
                    imagen = :imagen,
                    saldo = :saldo
                WHERE id = :id";

        $consulta = $this->conexion->prepare($sql);

        $consulta->bindValue(":nombre", $nombre);
        $consulta->bindValue(":imagen", $imagen);
        $consulta->bindValue(":saldo", $saldo);
        $consulta->bindValue(":id", $id, PDO::PARAM_INT);

        return $consulta->execute();
    }

    public function desactivar($id) {

        $sql = "UPDATE cuentas SET activa = FALSE WHERE id = :id";

        $consulta = $this->conexion->prepare($sql);
        $consulta->bindValue(":id", $id, PDO::PARAM_INT);

        return $consulta->execute();
    }

    public function eliminar($id) {

        $sql = "DELETE FROM cuentas WHERE id = :id";

        $consulta = $this->conexion->prepare($sql);
        $consulta->bindValue(":id", $id, PDO::PARAM_INT);

        return $consulta->execute();
    }
	public function reactivar($id) {

	    $sql = "UPDATE cuentas SET activa = TRUE WHERE id = :id";

	    $consulta = $this->conexion->prepare($sql);
	    $consulta->bindValue(":id", $id, PDO::PARAM_INT);

	    return $consulta->execute();
	}
}
