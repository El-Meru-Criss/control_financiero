
<?php
function escapar($valor) {
    return htmlspecialchars((string) $valor, ENT_QUOTES, "UTF-8");
}

function moneda($valor) {
    return "$" . number_format((float) $valor, 2, ",", ".");
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Cortes | Control financiero</title>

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
            <h1 class="fw-bold mb-1">Cortes</h1>
            <p class="text-secondary mb-0">
                Consulta los registros históricos de tus balances.
            </p>
        </div>

        <a href="../../controlador/cortes/registrar.php"
           class="btn btn-primary">
            <i class="fa-solid fa-plus me-2"></i>
            Nuevo corte
        </a>
    </div>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger">
            <?= escapar($error) ?>
        </div>
    <?php endif; ?>

    <?php if (empty($cortes)): ?>

        <div class="card">
            <div class="card-body text-center py-5">
                <i class="fa-solid fa-chart-pie fa-3x text-secondary mb-3"></i>
                <h5>No hay cortes registrados</h5>
                <p class="text-secondary">
                    Cuando registres un corte, aparecerá aquí.
                </p>

                <a href="../../controlador/cortes/registrar.php"
                   class="btn btn-primary">
                    Registrar primer corte
                </a>
            </div>
        </div>

    <?php else: ?>

        <div class="row g-4">

            <?php foreach ($cortes as $registro): ?>

                <div class="col-12 col-md-6 col-xl-4">

                    <div class="card h-100">

                        <div class="card-body p-4">

                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <h5 class="fw-bold mb-0">
                                    Corte #<?= (int) $registro["id"] ?>
                                </h5>

                                <span class="badge text-bg-light">
                                    <i class="fa-regular fa-calendar me-1"></i>
                                    <?= date("d/m/Y", strtotime($registro["fecha"])) ?>
                                </span>
                            </div>

                            <div class="mb-3">
                                <div class="text-secondary small">
                                    Saldo del negocio
                                </div>
                                <div class="fw-semibold fs-5">
                                    <?= moneda($registro["saldo_negocio"]) ?>
                                </div>
                            </div>

                            <div class="mb-3">
                                <div class="text-secondary small">
                                    Total bancario
                                </div>
                                <div class="fw-semibold fs-5">
                                    <?= moneda($registro["total_bancario"]) ?>
                                </div>
                            </div>

                            <hr>

                            <div class="mb-4">
                                <div class="text-secondary small">
                                    Saldo
                                </div>
                                <div class="fw-bold fs-4 <?= (float) $registro["saldo_familiar"] >= 0 ? "text-success" : "text-danger" ?>">
                                    <?= moneda($registro["saldo_familiar"]) ?>
                                </div>
                            </div>

                            	<div class="d-flex gap-2">

				    <a href="../../controlador/cortes/detalle.php?id=<?= (int) $registro["id"] ?>"
				       class="btn btn-outline-primary flex-grow-1">

				        <i class="fa-solid fa-eye me-2"></i>
				        Ver detalle

				    </a>

				    <form action="../../controlador/cortes/eliminar.php"
				          method="POST"
				          onsubmit="return confirm('¿Estás seguro de eliminar este corte y todos sus detalles? Esta acción no se puede deshacer.');">

				        <input type="hidden"
				               name="id"
				               value="<?= (int) $registro["id"] ?>">

				        <button type="submit"
				                class="btn btn-outline-danger"
				                title="Eliminar corte"
				                aria-label="Eliminar corte">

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
