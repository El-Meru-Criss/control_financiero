<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar cuenta</title>
</head>
<body>

    <h1>Editar cuenta bancaria</h1>

    <form method="POST" action="../../controlador/cuentas/editar.php">

        <input type="hidden" name="id"
               value="<?= (int)$registro["id"] ?>">

        <label for="nombre">Nombre</label>
        <input type="text" id="nombre" name="nombre"
               maxlength="100" required
               value="<?= htmlspecialchars($registro["nombre"]) ?>">

        <br><br>

        <label for="imagen">Ruta de imagen</label>
        <input type="text" id="imagen" name="imagen"
               maxlength="255"
               value="<?= htmlspecialchars($registro["imagen"] ?? "") ?>">

        <br><br>

        <label for="saldo">Saldo actual</label>
        <input type="number" id="saldo" name="saldo"
               step="0.01" min="0" required
               value="<?= htmlspecialchars($registro["saldo"]) ?>">

        <br><br>

        <button type="submit">Guardar cambios</button>

    </form>

    <a href="../../controlador/cuentas/listar.php">Cancelar</a>

</body>
</html>
