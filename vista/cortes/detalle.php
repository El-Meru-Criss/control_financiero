
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Detalle del corte</title>

    <link rel="stylesheet" href="/compartido/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="/compartido/fontawesome/css/all.min.css">
    <link rel="stylesheet" href="../../assets/css/estilos.css">

    <style>
        .fila-cuenta {
            display: flex;
            align-items: center;
            gap: 20px;
            padding: 18px;
        }

        .logo-cuenta {
            width: 75px;
            height: 75px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .logo-cuenta img {
            max-width: 100%;
            max-height: 70px;
            object-fit: contain;
        }

        .datos-cuenta {
            flex: 1;
            min-width: 0;
        }

        @media (max-width: 576px) {
            .fila-cuenta {
                gap: 14px;
                padding: 14px;
            }

            .logo-cuenta {
                width: 60px;
                height: 60px;
            }
        }
    </style>
</head>

<body>

<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="../../index.php">
            <i class="fa-solid fa-wallet me-2"></i>
            Control financiero
        </a>
	<a href="listar.php" class="btn btn-outline-light btn-sm">
            <i class="fa-solid fa-arrow-left me-1"></i>
            Volver
        </a>
    </div>
</nav>

<div class="container contenido">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1>Detalle del corte #<?= (int) $corte["id"] ?></h1>

            <p class="text-secondary mb-0">
                <i class="fa-regular fa-calendar me-1"></i>
                <?= htmlspecialchars($corte["fecha"]) ?>
            </p>
        </div>

    </div>

    <h5 class="mb-3">Resumen financiero</h5>

    <div class="row g-3 mb-4">

        <div class="col-12 col-md-4">
            <div class="card h-100">
                <div class="card-body">
                    <div class="text-secondary small">Saldo del negocio</div>
                    <h5 class="fw-bold">
                        $<?= number_format((float) $corte["saldo_negocio"], 2, ",", ".") ?>
                    </h5>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-4">
            <div class="card h-100">
                <div class="card-body">
                    <div class="text-secondary small">Total bancario</div>
                    <h5 class="fw-bold">
                        $<?= number_format((float) $corte["total_bancario"], 2, ",", ".") ?>
                    </h5>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-4">
            <div class="card h-100">
                <div class="card-body">
                    <div class="text-secondary small">Saldo familiar</div>
                    <h5 class="fw-bold <?= (float) $corte["saldo_familiar"] >= 0 ? "text-success" : "text-danger" ?>">
                        $<?= number_format((float) $corte["saldo_familiar"], 2, ",", ".") ?>
                    </h5>
                </div>
            </div>
        </div>

    </div>

    <h5 class="mb-3">Detalle de cuentas</h5>

    <div class="d-flex flex-column gap-3">

        <?php foreach ($detalles as $registro): ?>

            <div class="card w-100">

                <div class="fila-cuenta">

                    <div class="logo-cuenta">

                        <?php if (!empty($registro["imagen"])): ?>

                            <img
                                src="/proyectos/control_financiero/<?= htmlspecialchars(ltrim($registro["imagen"], "/")) ?>"
                                alt="Logo de <?= htmlspecialchars($registro["nombre_cuenta"]) ?>"
                                onerror="this.style.display='none';"
                            >

                        <?php else: ?>

                            <i class="fa-solid fa-building-columns fa-3x text-secondary"></i>

                        <?php endif; ?>

                    </div>

                    <div class="datos-cuenta">

                        <div class="fw-bold mb-1">
                            <?= htmlspecialchars($registro["nombre_cuenta"]) ?>
                        </div>

                        <div class="text-secondary small">
                            Saldo registrado
                        </div>

                        <div class="fw-semibold">
                            $<?= number_format((float) $registro["saldo"], 2, ",", ".") ?>
                        </div>

                    </div>

                </div>

            </div>

        <?php endforeach; ?>

        <?php if (empty($detalles)): ?>

            <div class="alert alert-light text-center">
                Este corte no tiene cuentas registradas.
            </div>

        <?php endif; ?>

    </div>

</div>

<script src="/compartido/bootstrap/js/bootstrap.bundle.min.js"></script>

</body>
</html>
