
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

    <title>Nuevo corte | Control financiero</title>

    <link rel="stylesheet" href="/compartido/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="/compartido/fontawesome/css/all.min.css">
    <link rel="stylesheet" href="/proyectos/control_financiero/assets/css/estilos.css">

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

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand fw-bold"
           href="/proyectos/control_financiero/index.php">
            <i class="fa-solid fa-wallet me-2"></i>
            Control financiero
        </a>

        <a href="../../controlador/cortes/listar.php"
           class="btn btn-outline-light btn-sm">
            <i class="fa-solid fa-arrow-left me-1"></i>
            Volver
        </a>
    </div>
</nav>

<main class="container contenido">

    <div class="mb-4">
        <h1 class="fw-bold">Registrar nuevo corte</h1>
        <p class="text-secondary">
            Ingresa los saldos actuales de tus cuentas bancarias.
        </p>
    </div>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger">
            <?= escapar($error) ?>
        </div>
    <?php endif; ?>

    <?php if (empty($cuentas)): ?>

        <div class="alert alert-warning">
            No hay cuentas activas para registrar un corte.
        </div>

        <a href="../../controlador/cuentas/listar.php"
           class="btn btn-outline-primary">
            Administrar cuentas
        </a>

    <?php else: ?>

        <form method="POST"
              action="../../controlador/cortes/registrar.php"
              id="formCorte">

            <div class="d-flex flex-column gap-3">

                <?php foreach ($cuentas as $cuenta): ?>

                    <div class="card">

                        <div class="fila-cuenta">

                            <div class="logo-cuenta">

                                <?php if (!empty($cuenta["imagen"])): ?>

                                    <img
                                        src="/proyectos/control_financiero/<?= escapar(ltrim($cuenta["imagen"], "/")) ?>"
                                        alt="Logo de <?= escapar($cuenta["nombre"]) ?>"
                                        onerror="this.style.display='none';"
                                    >

                                <?php else: ?>

                                    <i class="fa-solid fa-building-columns fa-3x text-secondary"></i>

                                <?php endif; ?>

                            </div>

                            <div class="datos-cuenta">

                                <label for="saldo_<?= (int) $cuenta["id"] ?>"
                                       class="form-label fw-bold mb-1">
                                    <?= escapar($cuenta["nombre"]) ?>
                                </label>

                                <div class="text-secondary small mb-2">
                                    Último saldo:
                                    $<?= number_format((float) $cuenta["saldo"], 2, ",", ".") ?>
                                </div>

                                <div class="input-group">
                                    <span class="input-group-text">$</span>

                                    <input
                                        type="number"
                                        class="form-control text-end saldo-cuenta"
                                        id="saldo_<?= (int) $cuenta["id"] ?>"
                                        name="saldos[<?= (int) $cuenta["id"] ?>]"
                                        min="0"
                                        step="0.01"
                                        value="<?= escapar($cuenta["saldo"]) ?>"
                                        required
                                    >
                                </div>

                            </div>

                        </div>

                    </div>

                <?php endforeach; ?>

            </div>

            <div class="card mt-4">
                <div class="card-body p-4">

                    <div class="d-flex justify-content-between align-items-center gap-3 mb-3">
                        <span class="fw-semibold">
                            Total bancario ingresado
                        </span>

                        <span class="fw-bold fs-4 text-nowrap"
                              id="totalBancario">
                            $0,00
                        </span>
                    </div>

                    <p class="text-secondary small mb-4">
                        El saldo del negocio se calculará automáticamente
                        a partir de tus movimientos registrados. El saldo
                        familiar será la diferencia entre el total bancario
                        y el saldo del negocio.
                    </p>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="fa-solid fa-floppy-disk me-2"></i>
                            Guardar corte
                        </button>

                        <a href="../../controlador/cortes/listar.php"
                           class="btn btn-outline-secondary">
                            Cancelar
                        </a>
                    </div>

                </div>
            </div>

        </form>

    <?php endif; ?>

</main>

<script src="/compartido/bootstrap/js/bootstrap.bundle.min.js"></script>

<script>
const saldos = document.querySelectorAll(".saldo-cuenta");
const totalBancario = document.getElementById("totalBancario");

function actualizarTotal() {

    let total = 0;

    saldos.forEach(function (campo) {
        const valor = parseFloat(campo.value);

        if (!isNaN(valor)) {
            total += valor;
        }
    });

    totalBancario.textContent = "$" +
        total.toLocaleString("es-CO", {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
}

saldos.forEach(function (campo) {
    campo.addEventListener("input", actualizarTotal);
});

actualizarTotal();
</script>

</body>
</html>
