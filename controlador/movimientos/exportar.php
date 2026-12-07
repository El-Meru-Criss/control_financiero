<?php

ob_start();

require_once __DIR__ . "/../../modelo/Exportar.php";

try {

    $exportador = new Exportar();

    $movimientos = $exportador->obtenerMovimientos();

    // Limpiar cualquier salida accidental.
    ob_clean();

    $nombreArchivo = "movimientos_" . date("Y-m-d") . ".csv";

    header("Content-Type: text/csv; charset=UTF-8");
    header(
        "Content-Disposition: attachment; filename=\"$nombreArchivo\""
    );

    $salida = fopen("php://output", "w");

    // BOM para Excel.
    fwrite($salida, "\xEF\xBB\xBF");

    fputcsv(
        $salida,
        ["concepto", "cantidad", "fecha"],
        ",",
        '"',
        ""
    );

    foreach ($movimientos as $movimiento) {

        fputcsv(
            $salida,
            [
                $movimiento["concepto"],
                $movimiento["cantidad"],
                $movimiento["fecha"]
            ],
            ",",
            '"',
            ""
        );
    }

    fclose($salida);
    exit;

} catch (Exception $e) {

    ob_end_clean();

    die("Error al exportar los movimientos: " . $e->getMessage());
}
