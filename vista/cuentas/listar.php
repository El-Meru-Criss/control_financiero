
<?php
function escapar($valor) {
    return htmlspecialchars((string) $valor, ENT_QUOTES, "UTF-8");
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Cuentas bancarias | Control financiero</title>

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

        <a href="/proyectos/control_financiero/index.php"
           class="btn btn-outline-light btn-sm">
            <i class="fa-solid fa-house me-1"></i>
            Inicio
        </a>
    </div>
</nav>

<main class="container contenido">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h1 class="fw-bold mb-1">Cuentas bancarias</h1>
            <p class="text-secondary mb-0">
                Administra tus cuentas y consulta sus saldos actuales.
            </p>
        </div>

        <a href="../../controlador/cuentas/registrar.php" class="btn btn-primary">
            <i class="fa-solid fa-plus me-2"></i>
            Nueva cuenta
        </a>
    </div>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger">
            <?= escapar($error) ?>
        </div>
    <?php endif; ?>

    <?php if (empty($cuentas)): ?>

        <div class="card">
            <div class="card-body text-center py-5">
                <i class="fa-solid fa-building-columns fa-3x text-secondary mb-3"></i>
                <h5>No hay cuentas registradas</h5>
                <p class="text-secondary">
                    Registra tu primera cuenta bancaria.
                </p>
                <a href="../../controlador/cuentas/registrar.php"
                   class="btn btn-primary">
                    Registrar cuenta
                </a>
            </div>
        </div>

    <?php else: ?>

        <div class="row g-4">

            <?php foreach ($cuentas as $registro): ?>

                <div class="col-12 col-sm-6 col-lg-4 col-xl-3">

                    <div class="card h-100 text-center">

                        <div class="card-body d-flex flex-column p-4">

                            <h5 class="fw-bold mb-3">
                                <?= escapar($registro["nombre"]) ?>
                            </h5>

                            <div class="d-flex align-items-center justify-content-center mb-3"
                                 style="height:130px;">

                                <?php if (!empty($registro["imagen"])): ?>

                                    <img
                                        src="/proyectos/control_financiero/<?= escapar(ltrim($registro["imagen"], "/")) ?>"
                                        alt="Logo de <?= escapar($registro["nombre"]) ?>"
                                        style="max-width:100%;max-height:120px;object-fit:contain;"
                                        onerror="this.style.display='none';"
                                    >

                                <?php else: ?>

                                    <i class="fa-solid fa-building-columns fa-4x text-secondary"></i>

                                <?php endif; ?>

                            </div>

                            <div class="mb-3">
                                <div class="fs-5 fw-bold">
                                    $<?= number_format((float) $registro["saldo"], 2, ",", ".") ?>
                                </div>

				<!-- Estado -->

				<!--
                                <?php if ($registro["activa"]): ?>
                                    <span class="badge text-bg-success">Activa</span>
                                <?php else: ?>
                                    <span class="badge text-bg-secondary">Inactiva</span>
                                <?php endif; ?>
				-->

                            </div>



                            <div class="d-flex justify-content-center gap-2 mt-auto">

                                <!-- Editar -->
                                <a href="../../controlador/cuentas/editar.php?id=<?= (int) $registro["id"] ?>"
                                   class="btn btn-outline-primary"
                                   title="Editar">
                                    <i class="fa-solid fa-pen"></i>
                                </a>

                                <!-- Desactivar o reactivar -->
                                <?php if ($registro["activa"]): ?>

                                    <form method="POST"
                                          action="../../controlador/cuentas/desactivar.php"
                                          onsubmit="return confirm('¿Deseas desactivar esta cuenta?');">

                                        <input type="hidden"
                                               name="id"
                                               value="<?= (int) $registro["id"] ?>">

                                        <button type="submit"
                                                class="btn btn-outline-warning"
                                                title="Desactivar">
                                            <i class="fa-solid fa-ban"></i>
                                        </button>
                                    </form>

                                <?php else: ?>

                                    <form method="POST"
                                          action="../../controlador/cuentas/reactivar.php">

                                        <input type="hidden"
                                               name="id"
                                               value="<?= (int) $registro["id"] ?>">

                                        <button type="submit"
                                                class="btn btn-outline-success"
                                                title="Reactivar">
                                            <i class="fa-solid fa-rotate-left"></i>
                                        </button>
                                    </form>

                                <?php endif; ?>

                                <!-- Eliminar -->
                                <form method="POST"
                                      action="../../controlador/cuentas/eliminar.php"
                                      onsubmit="return confirm('¿Eliminar definitivamente esta cuenta?');">

                                    <input type="hidden"
                                           name="id"
                                           value="<?= (int) $registro["id"] ?>">

                                    <button type="submit"
                                            class="btn btn-outline-danger"
                                            title="Eliminar">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </form>

                            </div>

                        </div>
                    </div>

                </div>

            <?php endforeach; ?>

        </div>

    <?php endif; ?>

</main>

<script src="/compartido/bootstrap/js/bootstrap.bundle.min.js"></script>

</body>
</html>
