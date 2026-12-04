<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalle del corte</title>
</head>
<body>

    <h1>Detalle del corte #<?= (int)$corte["id"] ?></h1>

    <p>Fecha: <?= htmlspecialchars($corte["fecha"]) ?></p>

    <h2>Resumen financiero</h2>

    <p>
        Saldo del negocio:
        $<?= number_format((float)$corte["saldo_negocio"], 2, ',', '.') ?>
    </p>

    <p>
        Total bancario:
        $<?= number_format((float)$corte["total_bancario"], 2, ',', '.') ?>
    </p>

    <p>
        Saldo familiar:
        $<?= number_format((float)$corte["saldo_familiar"], 2, ',', '.') ?>
    </p>

    <h2>Detalle de cuentas</h2>

    <table border="1" cellpadding="8">
        <thead>
            <tr>
                <th>Cuenta</th>
                <th>Saldo registrado</th>
            </tr>
        </thead>

        <tbody>

            <?php foreach ($detalles as $registro): ?>
                <tr>
                    <td><?= htmlspecialchars($registro["nombre_cuenta"]) ?></td>

                    <td>
                        $<?= number_format((float)$registro["saldo"], 2, ',', '.') ?>
                    </td>
                </tr>
            <?php endforeach; ?>

        </tbody>
    </table>

    <br>

    <a href="listar.php">Volver al historial</a>

</body>
</html>
