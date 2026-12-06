<?php

require_once __DIR__ . "/../../modelo/Cuentas.php";

$error = null;
$nombre = "";
$saldo = "0.00";
$archivoGuardado = null;

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nombre = trim($_POST["nombre"] ?? "");
    $saldo = $_POST["saldo"] ?? "0";

    if ($nombre === "") {
        $error = "El nombre de la cuenta es obligatorio.";

    } elseif (!is_numeric($saldo) || (float) $saldo < 0) {
        $error = "Ingresa un saldo válido.";

    } else {

        $imagen = null;

        if (isset($_FILES["imagen"]) &&
            $_FILES["imagen"]["error"] !== UPLOAD_ERR_NO_FILE) {

            $archivo = $_FILES["imagen"];

            if ($archivo["error"] !== UPLOAD_ERR_OK) {
                $error = "Ocurrió un error al subir la imagen.";

            } elseif ($archivo["size"] > 2 * 1024 * 1024) {
                $error = "La imagen no puede superar los 2 MB.";

            } else {

                $informacion = getimagesize($archivo["tmp_name"]);
                $tipo = $informacion["mime"] ?? "";

                $formatos = [
                    "image/png" => "png",
                    "image/jpeg" => "jpg",
                    "image/webp" => "webp"
                ];

                if ($informacion === false || !isset($formatos[$tipo])) {
                    $error = "El archivo debe ser una imagen PNG, JPG o WEBP.";

                } else {

                    $directorio = __DIR__ . "/../../assets/img/bancos/";

                    if (!is_dir($directorio)) {
                        mkdir($directorio, 0755, true);
                    }

                    $nombreArchivo = bin2hex(random_bytes(16))
                                   . "." . $formatos[$tipo];

                    $destino = $directorio . $nombreArchivo;

                    if (move_uploaded_file($archivo["tmp_name"], $destino)) {
                        $imagen = "assets/img/bancos/" . $nombreArchivo;
                        $archivoGuardado = $destino;
                    } else {
                        $error = "No se pudo guardar la imagen.";
                    }
                }
            }
        }

        if ($error === null) {

            try {

                $cuenta = new Cuentas();
                $cuenta->registrar($nombre, $imagen, $saldo);

                header("Location: listar.php");
                exit;

            } catch (Throwable $e) {

                if ($archivoGuardado !== null &&
                    file_exists($archivoGuardado)) {
                    unlink($archivoGuardado);
                }

                $error = "No se pudo registrar la cuenta.";
            }
        }
    }
}

require __DIR__ . "/../../vista/cuentas/formulario.php";
