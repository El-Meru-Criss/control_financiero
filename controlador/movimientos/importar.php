<?php

session_start();

require_once __DIR__ . "/../../modelo/Importar.php";

$registros = [];
$errores = [];
$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $accion = $_POST["accion"] ?? "";

    // PASO 1: LEER Y VALIDAR EL CSV
    if ($accion === "revisar") {

        if (
            !isset($_FILES["archivo"]) ||
            $_FILES["archivo"]["error"] !== UPLOAD_ERR_OK
        ) {
            $errores[] = "No se pudo recibir el archivo.";
        } else {

            $archivo = $_FILES["archivo"]["tmp_name"];

            if (
                strtolower(pathinfo(
                    $_FILES["archivo"]["name"],
                    PATHINFO_EXTENSION
                )) !== "csv"
            ) {
                $errores[] = "El archivo debe tener formato CSV.";
            } else {

                $handle = fopen($archivo, "r");

                if ($handle === false) {
                    $errores[] = "No se pudo leer el archivo.";
                } else {

                    $encabezados = fgetcsv($handle, 0, ",", '"', "");

                    if ($encabezados !== false) {

                        // Eliminar BOM UTF-8 si existe.
                        $encabezados[0] = preg_replace(
                            '/^\xEF\xBB\xBF/',
                            '',
                            $encabezados[0]
                        );

                        $encabezados = array_map(
                            "trim",
                            $encabezados
                        );

                        if (
                            $encabezados !== [
                                "concepto",
                                "cantidad",
                                "fecha"
                            ]
                        ) {
                            $errores[] =
                                "Las columnas del CSV no son válidas.";
                        } else {

                            $numeroFila = 1;

                            while (
                                ($fila = fgetcsv($handle, 0, ",", '"', "")) !== false
                            ) {

                                $numeroFila++;

                                if (
                                    count($fila) !== 3
                                ) {
                                    $errores[] =
                                        "Fila $numeroFila: cantidad de columnas incorrecta.";
                                    continue;
                                }

                                $concepto = trim($fila[0]);
                                $cantidad = trim($fila[1]);
                                $fecha = trim($fila[2]);

                                if (
                                    $cantidad === "" ||
                                    !is_numeric($cantidad)
                                ) {
                                    $errores[] =
                                        "Fila $numeroFila: cantidad inválida.";
                                    continue;
                                }

                                if (
                                    !preg_match(
                                        '/^\d{4}-\d{2}-\d{2}$/',
                                        $fecha
                                    )
                                ) {
                                    $errores[] =
                                        "Fila $numeroFila: fecha inválida.";
                                    continue;
                                }

                                $partes = explode("-", $fecha);

                                if (
                                    !checkdate(
                                        (int)$partes[1],
                                        (int)$partes[2],
                                        (int)$partes[0]
                                    )
                                ) {
                                    $errores[] =
                                        "Fila $numeroFila: fecha inexistente.";
                                    continue;
                                }

                                if ((float)$cantidad == 0) {
                                    $errores[] =
                                        "Fila $numeroFila: la cantidad no puede ser cero.";
                                    continue;
                                }

                                $registros[] = [
                                    "concepto" => $concepto,
                                    "cantidad" => $cantidad,
                                    "fecha" => $fecha
                                ];
                            }
                        }
                    } else {
                        $errores[] = "El archivo está vacío.";
                    }

                    fclose($handle);
                }
            }
        }

        if (empty($errores) && !empty($registros)) {

            $_SESSION["importacion_registros"] = $registros;

            $mensaje =
                "Archivo validado correctamente. Revisa los registros antes de importar.";

        } elseif (empty($errores)) {

            $errores[] = "El archivo no contiene movimientos.";
        }
    }

    // PASO 2: CONFIRMAR LA IMPORTACIÓN
    elseif ($accion === "confirmar") {

        if (
            empty($_SESSION["importacion_registros"])
        ) {
            $errores[] =
                "No hay registros pendientes de importar.";
        } else {

            try {

                $importador = new Importar();

                $cantidad = $importador->insertar(
                    $_SESSION["importacion_registros"]
                );

                unset($_SESSION["importacion_registros"]);

                $mensaje =
                    "Importación completada: $cantidad movimientos registrados.";

            } catch (Exception $e) {

                $errores[] =
                    "Error durante la importación: " . $e->getMessage();
            }
        }
    }

    // CANCELAR LA IMPORTACIÓN
    elseif ($accion === "cancelar") {

        unset($_SESSION["importacion_registros"]);

        $mensaje = "Importación cancelada.";
    }
}

if (empty($registros)) {
    $registros =
        $_SESSION["importacion_registros"] ?? [];
}

require_once __DIR__ . "/../../vista/movimientos/importar.php";

