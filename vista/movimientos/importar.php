
<?php

function escapar($valor) {
    return htmlspecialchars((string)$valor, ENT_QUOTES, "UTF-8");
}

$totalIngresos = 0;
$totalGastos = 0;
$totalNeto = 0;

foreach ($registros as $registro) {

    $cantidad = (float)$registro["cantidad"];

    if ($cantidad > 0) {
        $totalIngresos += $cantidad;
    } else {
        $totalGastos += abs($cantidad);
    }

    $totalNeto += $cantidad;
}

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Importar movimientos</title>

    <link rel="stylesheet"
          href="/compartido/bootstrap/css/bootstrap.min.css">

    <link rel="stylesheet"
          href="/compartido/fontawesome/css/all.min.css">

    <link rel="stylesheet"
          href="/proyectos/control_financiero/assets/css/estilos.css">
</head>

<body>

<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <a href="../../index.php" class="navbar-brand">
            <i class="fa-solid fa-wallet me-2"></i>
            Control financiero
        </a>

        <a href="../../controlador/movimientos/listar.php"
           class="btn btn-outline-light btn-sm">
            <i class="fa-solid fa-arrow-left me-1"></i>
            Movimientos
        </a>
    </div>
</nav>

<div class="container contenido">

    <div class="mb-4">
        <h1>Importar movimientos</h1>
        <p class="text-muted">
            Carga los movimientos históricos desde un archivo CSV.
        </p>
    </div>

    <?php if (!empty($mensaje)): ?>
        <div class="alert alert-success">
            <?= escapar($mensaje) ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($errores)): ?>
        <div class="alert alert-danger">
            <strong>Se encontraron problemas:</strong>

            <ul class="mb-0 mt-2">
                <?php foreach ($errores as $error): ?>
                    <li><?= escapar($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <?php if (empty($registros)): ?>

        <div class="card">
            <div class="card-body p-4">

                <h5 class="mb-3">
                    <i class="fa-solid fa-file-csv me-2"></i>
                    Seleccionar archivo
                </h5>

                <form
                    action="../../controlador/movimientos/importar.php"
                    method="POST"
                    enctype="multipart/form-data">

                    <input type="hidden" name="accion" value="revisar">

                    <div class="mb-3">
                        <label for="archivo" class="form-label">
                            Archivo CSV
                        </label>

                        <input
                            type="file"
                            class="form-control"
                            id="archivo"
                            name="archivo"
                            accept=".csv"
                            required>
                    </div>

                    <div class="alert alert-info">
                        <i class="fa-solid fa-circle-info me-2"></i>

                        Los movimientos sin fecha se registrarán con fecha de
                        <strong>HOY</strong> Si no la tienen.
                    </div>

                    <button type="submit" class="btn btn-primary">
                        <i class="fa-solid fa-magnifying-glass me-1"></i>
                        Revisar archivo
                    </button>

                </form>

            </div>
        </div>

    <?php else: ?>

        <div class="alert alert-info">
            <i class="fa-solid fa-circle-check me-2"></i>
            Archivo validado. Revisa los datos antes de confirmar.
        </div>

        <div class="row g-3 mb-4">

            <div class="col-md-4">
                <div class="card h-100">
                    <div class="card-body">
                        <small class="text-muted">Ingresos</small>
                        <h4 class="text-success mb-0">
                            $<?= number_format($totalIngresos, 0, ",", ".") ?>
                        </h4>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card h-100">
                    <div class="card-body">
                        <small class="text-muted">Gastos</small>
                        <h4 class="text-danger mb-0">
                            $<?= number_format($totalGastos, 0, ",", ".") ?>
                        </h4>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card h-100">
                    <div class="card-body">
                        <small class="text-muted">Saldo neto</small>
                        <h4 class="mb-0 <?= $totalNeto >= 0 ? 'text-success' : 'text-danger' ?>">
                            $<?= number_format($totalNeto, 0, ",", ".") ?>
                        </h4>
                    </div>
                </div>
            </div>

        </div>

        <div class="card mb-4">
            <div class="card-body">

                <h5>Resumen de importación</h5>

                <p class="mb-1">
                    Registros encontrados:
                    <strong><?= count($registros) ?></strong>
                </p>

                <p class="mb-1">
                    Registros sin concepto:
                    <strong>
                        <?= count(array_filter(
                            $registros,
                            fn($r) => trim($r["concepto"]) === ""
                        )) ?>
                    </strong>
                </p>

                <p class="mb-0">
                    Fecha asignada:
                    <strong>HOY</strong>
                </p>

            </div>
        </div>

        <div class="card mb-4">

            <div class="card-body">

                <h5 class="mb-3">Vista previa</h5>

                <div class="table-responsive">

                    <table class="table table-hover">

                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Concepto</th>
                                <th>Fecha</th>
                                <th class="text-end">Cantidad</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php foreach (
                                array_slice($registros, 0, 20)
                                as $i => $registro
                            ): ?>

                                <tr>
                                    <td><?= $i + 1 ?></td>

                                    <td>
                                        <?= escapar(
                                            $registro["concepto"] ?: "Sin concepto"
                                        ) ?>
                                    </td>

                                    	<td>
					    <?= date("d/m/Y", strtotime($registro["fecha"])) ?>
					</td>

                                    	<td class="text-end fw-semibold <?= (float)$registro["cantidad"] >= 0 ? 'text-success' : 'text-danger' ?>">
					    <?= (float)$registro["cantidad"] < 0 ? '- ' : '' ?>$
					    <?= number_format(
					        abs((float)$registro["cantidad"]),
					        0,
					        ",",
					        "."
					    ) ?>
					</td>
                                </tr>

                            <?php endforeach; ?>

                        </tbody>

                    </table>

                </div>

                <?php if (count($registros) > 20): ?>
                    <p class="text-muted mb-0">
                        Mostrando los primeros 20 de
                        <?= count($registros) ?> movimientos.
                    </p>
                <?php endif; ?>

            </div>

        </div>

        <div class="d-flex flex-column flex-md-row gap-2">

            <form
                action="../../controlador/movimientos/importar.php"
                method="POST"
                onsubmit="return confirm('¿Confirmas la importación de <?= count($registros) ?> movimientos?');">

                <input type="hidden" name="accion" value="confirmar">

                <button type="submit" class="btn btn-success">
                    <i class="fa-solid fa-database me-1"></i>
                    Confirmar importación
                </button>

            </form>

            <form
                action="../../controlador/movimientos/importar.php"
                method="POST">

                <input type="hidden" name="accion" value="cancelar">

                <button type="submit" class="btn btn-outline-danger">
                    <i class="fa-solid fa-xmark me-1"></i>
                    Cancelar
                </button>

            </form>

        </div>

    <?php endif; ?>

</div>

<script src="/compartido/bootstrap/js/bootstrap.bundle.min.js"></script>

</body>
</html>
