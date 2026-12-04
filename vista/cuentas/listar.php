<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cuentas bancarias</title>
</head>
<body>

    <h1>Cuentas bancarias</h1>

    <a href="registrar.php">Registrar cuenta</a>

    <table border="1" cellpadding="8">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Imagen</th>
                <th>Saldo actual</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>

        <tbody>
            <?php if (empty($cuentas)): ?>

                <tr>
                    <td colspan="6">No hay cuentas registradas.</td>
                </tr>

            <?php else: ?>

                <?php foreach ($cuentas as $registro): ?>
                    <tr>
                        <td><?= (int) $registro["id"] ?></td>

                        <td><?= htmlspecialchars($registro["nombre"]) ?></td>

                        <td><?= htmlspecialchars($registro["imagen"] ?? "") ?></td>

                        <td>
                            $<?= number_format((float) $registro["saldo"], 2, ',', '.') ?>
                        </td>

                        <td>
                            <?= $registro["activa"] ? "Activa" : "Inactiva" ?>
                        </td>

                        <td>
                            <a href="editar.php?id=<?= (int) $registro["id"] ?>">
                                Editar
                            </a>

                            <?php if ($registro["activa"]): ?>

				    <form method="POST"
				          action="desactivar.php"
				          style="display:inline;"
				          onsubmit="return confirm('¿Desactivar esta cuenta?');">

				        <input type="hidden" name="id"
				               value="<?= (int) $registro["id"] ?>">

				        <button type="submit">Desactivar</button>
				    </form>

				<?php else: ?>

				    <form method="POST"
				          action="reactivar.php"
				          style="display:inline;">

				        <input type="hidden" name="id"
				               value="<?= (int) $registro["id"] ?>">

				        <button type="submit">Reactivar</button>
				    </form>

				<?php endif; ?>

                            <form method="POST"
                                  action="eliminar.php"
                                  style="display:inline;"
                                  onsubmit="return confirm('¿Eliminar definitivamente esta cuenta?');">

                                <input type="hidden" name="id"
                                       value="<?= (int) $registro["id"] ?>">

                                <button type="submit">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>

            <?php endif; ?>
        </tbody>
    </table>

</body>
</html>
