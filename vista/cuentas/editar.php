<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Editar cuenta | Control financiero</title>

    <link rel="stylesheet" href="/compartido/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="/compartido/fontawesome/css/all.min.css">
    <link rel="stylesheet" href="/proyectos/control_financiero/assets/css/estilos.css">
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand fw-bold"
           href="/proyectos/control_financiero/index.php">
            <i class="fa-solid fa-wallet me-2"></i>
            Control financiero
        </a>

        <a href="../../controlador/cuentas/listar.php"
           class="btn btn-outline-light btn-sm">
            <i class="fa-solid fa-arrow-left me-1"></i>
            Volver
        </a>
    </div>
</nav>

<main class="container contenido">

    <div class="mb-4">
        <h1 class="fw-bold">Editar cuenta</h1>
        <p class="text-secondary">
            Modifica la información de tu cuenta bancaria.
        </p>
    </div>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger">
            <?= htmlspecialchars($error, ENT_QUOTES, "UTF-8") ?>
        </div>
    <?php endif; ?>

    <div class="card">
        <div class="card-body p-4">

            <form method="POST"
                  action="../../controlador/cuentas/editar.php"
                  enctype="multipart/form-data">

                <input type="hidden"
                       name="id"
                       value="<?= (int) $registro["id"] ?>">

                <div class="mb-4">
                    <label for="nombre" class="form-label fw-semibold">
                        Nombre de la cuenta
                    </label>

                    <input type="text"
                           class="form-control form-control-lg"
                           id="nombre"
                           name="nombre"
                           maxlength="100"
                           value="<?= htmlspecialchars($registro["nombre"], ENT_QUOTES, "UTF-8") ?>"
                           required>
                </div>

                <div class="mb-4">
                    <label for="imagen" class="form-label fw-semibold">
                        Logo de la cuenta
                    </label>

                    <input type="file"
                           class="form-control"
                           id="imagen"
                           name="imagen"
                           accept=".png,.jpg,.jpeg,.webp,image/png,image/jpeg,image/webp">

                    <div class="form-text">
                        PNG, JPG o WEBP. Máximo 2 MB.
                        Si no seleccionas otra imagen, se conservará la actual.
                    </div>

                    <div class="text-center mt-3">

                        <img
                            id="vistaPrevia"
                            src="<?= !empty($registro["imagen"])
                                ? "/proyectos/control_financiero/" . htmlspecialchars(ltrim($registro["imagen"], "/"), ENT_QUOTES, "UTF-8")
                                : "" ?>"
                            alt="Logo de la cuenta"
                            style="max-width:150px;max-height:120px;object-fit:contain;<?= empty($registro["imagen"]) ? "display:none;" : "" ?>"
                        >

                        <?php if (empty($registro["imagen"])): ?>
                            <div id="sinImagen" class="text-secondary">
                                <i class="fa-solid fa-building-columns fa-3x"></i>
                                <p class="mt-2 mb-0">Sin logo registrado</p>
                            </div>
                        <?php else: ?>
                            <div id="sinImagen" class="text-secondary" style="display:none;">
                                <i class="fa-solid fa-building-columns fa-3x"></i>
                                <p class="mt-2 mb-0">Sin logo registrado</p>
                            </div>
                        <?php endif; ?>

                    </div>
                </div>

                <div class="mb-4">
                    <label for="saldo" class="form-label fw-semibold">
                        Saldo actual
                    </label>

                    <div class="input-group input-group-lg">
                        <span class="input-group-text">$</span>

                        <input type="number"
                               class="form-control"
                               id="saldo"
                               name="saldo"
                               min="0"
                               step="0.01"
                               value="<?= htmlspecialchars((string) $registro["saldo"], ENT_QUOTES, "UTF-8") ?>"
                               required>
                    </div>
                </div>

                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-primary btn-lg">
                        <i class="fa-solid fa-floppy-disk me-2"></i>
                        Guardar cambios
                    </button>

                    <a href="../../controlador/cuentas/listar.php"
                       class="btn btn-outline-secondary">
                        Cancelar
                    </a>
                </div>

            </form>

        </div>
    </div>

</main>

<script src="/compartido/bootstrap/js/bootstrap.bundle.min.js"></script>

<script>
const selector = document.getElementById("imagen");
const vistaPrevia = document.getElementById("vistaPrevia");
const sinImagen = document.getElementById("sinImagen");

selector.addEventListener("change", function () {

    const archivo = this.files[0];

    if (!archivo) {
        return;
    }

    vistaPrevia.src = URL.createObjectURL(archivo);
    vistaPrevia.style.display = "inline-block";

    if (sinImagen) {
        sinImagen.style.display = "none";
    }
});
</script>

</body>
</html>
