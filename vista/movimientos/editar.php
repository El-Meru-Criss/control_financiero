<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar movimiento</title>
</head>
<body>

    <h1>Editar movimiento</h1>

    <form method="POST" action="../../controlador/movimientos/editar.php">

        <input type="hidden" name="id"
               value="<?= htmlspecialchars($registro["id"]) ?>">

        <label for="concepto">Concepto</label>
        <input
            type="text"
            id="concepto"
            name="concepto"
            maxlength="255"
            value="<?= htmlspecialchars($registro["concepto"] ?? "") ?>"
        >

        <br><br>

        <label for="cantidad">Cantidad</label>
        <input
            type="number"
            id="cantidad"
            name="cantidad"
            step="0.01"
            required
            value="<?= htmlspecialchars($registro["cantidad"]) ?>"
        >

        <br><br>

        <button type="submit">Guardar cambios</button>

    </form>

    <a href="../../controlador/movimientos/listar.php">Cancelar</a>

</body>
</html>
