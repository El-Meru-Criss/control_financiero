<?php

require_once __DIR__ . "/conexion.php";

class Importar {

    private $conexion;

    public function __construct() {
        $this->conexion = (new Conexion())->conectar();
    }

    public function insertar($registros) {

        try {

            $this->conexion->beginTransaction();

            $sql = "INSERT INTO movimientos
                    (concepto, cantidad, fecha)
                    VALUES (:concepto, :cantidad, :fecha)";

            $consulta = $this->conexion->prepare($sql);

            foreach ($registros as $registro) {

                $concepto = trim($registro["concepto"]);

                $consulta->bindValue(
                    ":concepto",
                    $concepto === "" ? null : $concepto,
                    $concepto === "" ? PDO::PARAM_NULL : PDO::PARAM_STR
                );

                $consulta->bindValue(
                    ":cantidad",
                    $registro["cantidad"]
                );

                $consulta->bindValue(
                    ":fecha",
                    $registro["fecha"]
                );

                $consulta->execute();
            }

            $this->conexion->commit();

            return count($registros);

        } catch (Exception $e) {

            if ($this->conexion->inTransaction()) {
                $this->conexion->rollBack();
            }

            throw $e;
        }
    }
}
