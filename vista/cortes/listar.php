<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Historial de cortes</title>
</head>
<body>

    <h1>Historial de cortes financieros</h1>

    <a href="registrar.php">Registrar nuevo corte</a>

    <table border="1" cellpadding="8">
        <thead>
            <tr>
                <th>ID</th>
                <th>Fecha</th>
                <th>Saldo del negocio</th>
                <th>Total bancario</th>
                <th>Saldo familiar</th>
                <th>Acciones</th>
            </tr>
        </thead>

        <tbody>

            <?php if (empty($cortes)): ?>

                <tr>
                    <td colspan="6">No hay cortes registrados.</td>
                </tr>

            <?php else: ?>

                <?php foreach ($cortes as $registro): ?>

                    <tr>
                        <td><?= (int) $registro["id"] ?></td>

                        <td><?= htmlspecialchars($registro["fecha"]) ?></td>

                        <td>
                            $<?= number_format((float) $registro["saldo_negocio"], 2, ',', '.') ?>
                        </td>

                        <td>
                            $<?= number_format((float) $registro["total_bancario"], 2, ',', '.') ?>
                        </td>

                        <td>
                            $<?= number_format((float) $registro["saldo_familiar"], 2, ',', '.') ?>
                        </td>

                        <td>
                            <a href="detalle.php?id=<?= (int) $registro["id"] ?>">
                                Ver detalle
                            </a>
                        </td>
                    </tr>

                <?php endforeach; ?>

            <?php endif; ?>

        </tbody>
    </table>

</body>
</html>
