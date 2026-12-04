<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrar corte</title>
</head>
<body>

    <h1>Registrar corte financiero</h1>

    <?php if (isset($error)): ?>
        <p style="color:red;">
            <?= htmlspecialchars($error) ?>
        </p>
    <?php endif; ?>

    <form method="POST" action="registrar.php">

        <h2>Saldos de las cuentas</h2>

        <?php foreach ($cuentas as $cuenta): ?>

            <div>
                <label for="cuenta_<?= (int)$cuenta["id"] ?>">
                    <?= htmlspecialchars($cuenta["nombre"]) ?>
                </label>

                <input
                    type="number"
                    id="cuenta_<?= (int)$cuenta["id"] ?>"
                    name="saldos[<?= (int)$cuenta["id"] ?>]"
                    min="0"
                    step="0.01"
                    value="<?= htmlspecialchars($cuenta["saldo"]) ?>"
                    required
                >
            </div>

            <br>

        <?php endforeach; ?>

        <button type="submit"
                onclick="return confirm('¿Guardar este corte financiero?');">
            Guardar corte
        </button>

    </form>

    <br>

    <a href="listar.php">Volver al historial</a>

</body>
</html>
