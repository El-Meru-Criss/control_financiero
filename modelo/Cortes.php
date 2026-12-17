<?php

require_once __DIR__ . "/conexion.php";

class Cortes {

    private $conexion;

    public function __construct() {
        $db = new Conexion();
        $this->conexion = $db->conectar();
    }

    public function listar() {

        $sql = "SELECT * FROM cortes ORDER BY fecha DESC, id DESC";

        return $this->conexion->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtener($id) {

        $sql = "SELECT * FROM cortes WHERE id = :id";

        $consulta = $this->conexion->prepare($sql);
        $consulta->bindValue(":id", $id, PDO::PARAM_INT);
        $consulta->execute();

        return $consulta->fetch(PDO::FETCH_ASSOC);
    }

    public function obtenerDetalle($corteId) {

        $sql = "SELECT
                dc.*,
                c.imagen
            FROM detalle_corte dc
            LEFT JOIN cuentas c
                ON c.id = dc.cuenta_id
            WHERE dc.corte_id = :corte_id
            ORDER BY dc.nombre_cuenta ASC";

        $consulta = $this->conexion->prepare($sql);
        $consulta->bindValue(":corte_id", $corteId, PDO::PARAM_INT);
        $consulta->execute();

        return $consulta->fetchAll(PDO::FETCH_ASSOC);
    }

    public function registrar($saldos) {

        try {

            $this->conexion->beginTransaction();

            // Obtener y bloquear las cuentas activas
            $sql = "SELECT id, nombre FROM cuentas
                    WHERE activa = TRUE
                    ORDER BY id
                    FOR UPDATE";

            $cuentas = $this->conexion->query($sql)->fetchAll(PDO::FETCH_ASSOC);

            if (empty($cuentas)) {
                throw new Exception("No hay cuentas activas.");
            }

            $totalBancario = 0;

            // Validar que se haya recibido el saldo de cada cuenta
            foreach ($cuentas as $cuenta) {

                $id = $cuenta["id"];

                if (!isset($saldos[$id]) ||
                    !is_numeric($saldos[$id]) ||
                    (float) $saldos[$id] < 0) {

                    throw new Exception("Saldo inválido para una cuenta.");
                }

                $totalBancario += (float) $saldos[$id];
            }

            // Calcular saldo del negocio
            $sql = "SELECT COALESCE(SUM(cantidad), 0) FROM movimientos";

            $saldoNegocio = (float) $this->conexion
                ->query($sql)
                ->fetchColumn();

            // Calcular saldo familiar
            $saldoFamiliar = $totalBancario - $saldoNegocio;

            // Guardar resumen del corte
            $sql = "INSERT INTO cortes
                    (saldo_negocio, total_bancario, saldo_familiar)
                    VALUES (:negocio, :bancario, :familiar)";

            $consulta = $this->conexion->prepare($sql);

            $consulta->execute([
                ":negocio" => $saldoNegocio,
                ":bancario" => $totalBancario,
                ":familiar" => $saldoFamiliar
            ]);

            $corteId = $this->conexion->lastInsertId();

            // Preparar consultas para guardar los detalles
            $sqlDetalle = "INSERT INTO detalle_corte
                           (corte_id, cuenta_id, nombre_cuenta, saldo)
                           VALUES (:corte, :cuenta, :nombre, :saldo)";

            $consultaDetalle = $this->conexion->prepare($sqlDetalle);

            $sqlActualizar = "UPDATE cuentas
                              SET saldo = :saldo
                              WHERE id = :id";

            $consultaActualizar = $this->conexion->prepare($sqlActualizar);

            // Guardar cada saldo y actualizar la cuenta
            foreach ($cuentas as $cuenta) {

                $id = $cuenta["id"];
                $saldo = $saldos[$id];

                $consultaDetalle->execute([
                    ":corte" => $corteId,
                    ":cuenta" => $id,
                    ":nombre" => $cuenta["nombre"],
                    ":saldo" => $saldo
                ]);

                $consultaActualizar->execute([
                    ":saldo" => $saldo,
                    ":id" => $id
                ]);
            }

            $this->conexion->commit();

            return $corteId;

        } catch (Throwable $e) {

            if ($this->conexion->inTransaction()) {
                $this->conexion->rollBack();
            }

            throw $e;
        }
    }

	//Eliminar un corte

	public function eliminar($id) {

    		$sql = "DELETE FROM cortes WHERE id = :id";

	    	$consulta = $this->conexion->prepare($sql);

	    	$consulta->bindValue(":id", $id, PDO::PARAM_INT);

	    	return $consulta->execute();

	}

}
