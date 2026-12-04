<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrar cuenta</title>
</head>
<body>

    <h1>Registrar cuenta bancaria</h1>

    <form method="POST" action="../../controlador/cuentas/registrar.php">

        <label for="nombre">Nombre de la cuenta</label>
        <input type="text" id="nombre" name="nombre" maxlength="100" required>

        <br><br>

        <label for="imagen">Ruta de imagen</label>
        <input type="text" id="imagen" name="imagen" maxlength="255">

        <br><br>

        <label for="saldo">Saldo actual</label>
        <input type="number" id="saldo" name="saldo" step="0.01" min="0" required>

        <br><br>

        <button type="submit">Registrar cuenta</button>

    </form>

    <a href="../../controlador/cuentas/listar.php">Volver al listado</a>

</body>
</html>
