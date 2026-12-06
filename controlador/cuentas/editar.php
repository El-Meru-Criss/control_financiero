<?php

require_once __DIR__ . "/../../modelo/Cuentas.php";

$error = null;
$cuenta = new Cuentas();

$id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);

if (!$id) {
    $id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);
}

if (!$id) {
    header("Location: listar.php");
    exit;
}

$registro = $cuenta->obtener($id);

if (!$registro) {
    header("Location: listar.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nombre = trim($_POST["nombre"] ?? "");
    $saldo = $_POST["saldo"] ?? "";

    if ($nombre === "") {
        $error = "El nombre de la cuenta es obligatorio.";

    } elseif (!is_numeric($saldo) || (float) $saldo < 0) {
        $error = "Ingresa un saldo válido.";

    } else {

        $imagen = $registro["imagen"];
        $archivoGuardado = null;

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

                $cuenta->actualizar($id, $nombre, $imagen, $saldo);

                header("Location: listar.php");
                exit;

            } catch (Throwable $e) {

                if ($archivoGuardado !== null &&
                    file_exists($archivoGuardado)) {
                    unlink($archivoGuardado);
                }

                $error = "No se pudieron guardar los cambios.";
            }
        }

        $registro["nombre"] = $nombre;
        $registro["saldo"] = $saldo;
        $registro["imagen"] = $imagen;
    }
}

require __DIR__ . "/../../vista/cuentas/editar.php";
