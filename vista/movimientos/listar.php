
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Movimientos | Control financiero</title>

    <link rel="stylesheet"
          href="/compartido/bootstrap/css/bootstrap.min.css">

    <link rel="stylesheet"
          href="/compartido/fontawesome/css/all.min.css">

    <link rel="stylesheet"
          href="/proyectos/control_financiero/assets/css/estilos.css">
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand fw-bold"
           href="/proyectos/control_financiero/index.php">
            <i class="fa-solid fa-wallet me-2"></i>
            Control financiero
        </a>

        <a href="/proyectos/control_financiero/index.php"
           class="btn btn-outline-light btn-sm">
            <i class="fa-solid fa-house me-1"></i>
            Inicio
        </a>
    </div>
</nav>

<main class="container contenido">

    <div class="d-flex flex-wrap justify-content-between
                align-items-center gap-3 mb-4">

        <div>
            <h1 class="fw-bold mb-1">Movimientos</h1>
            <p class="text-secondary mb-0">
                Registro de ingresos y gastos del negocio.
            </p>
        </div>

        <a href="movimientos.php" class="btn btn-primary">
            <i class="fa-solid fa-plus me-2"></i>
            Nuevo movimiento
        </a>

    </div>

    <!-- Resumen -->
    <div class="card mb-4">
        <div class="card-body">
            <div class="d-flex align-items-center gap-3">

                <div class="icono-resumen">
                    <i class="fa-solid fa-wallet"></i>
                </div>

                <div>
                    <p class="text-secondary mb-1">
                        Saldo actual del negocio
                    </p>

                    <h3 class="fw-bold mb-0
                        <?= (float)$saldo >= 0 ? 'text-success' : 'text-danger' ?>">
                        $<?= number_format((float)$saldo, 2, ',', '.') ?>
                    </h3>
                </div>

            </div>
        </div>
    </div>

    <!-- Tabla -->
    <div class="card">

        <div class="card-header bg-white py-3">

	    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">

	        <h5 class="mb-0 fw-bold">

	            <i class="fa-solid fa-list me-2"></i>

	            Historial de movimientos

	        </h5>

	        <span class="text-secondary small">
	            Mostrando
	            <?= $totalMovimientos > 0 ? $desplazamiento + 1 : 0 ?>
	            -
	            <?= min($desplazamiento + count($movimientos), $totalMovimientos) ?>
	            de <?= $totalMovimientos ?> movimientos
	        </span>

	    </div>

	</div>

        <div class="card-body p-0">

            <?php if (empty($movimientos)): ?>

                <div class="text-center py-5">
                    <i class="fa-solid fa-inbox fa-3x text-secondary mb-3"></i>
                    <p class="text-secondary mb-0">
                        No hay movimientos registrados.
                    </p>
                </div>

            <?php else: ?>

                <div class="table-responsive">

                    <table class="table table-hover mb-0">

                        <thead class="table-light">
                            <tr>
                                <!-- <th>Fecha</th> -->
                                <th>Concepto</th>
                                <th class="text-center">Cantidad</th>
                                <th class="text-center">Acciones</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php foreach ($movimientos as $registro): ?>

                                <?php
                                    $cantidad = (float)$registro["cantidad"];
                                    $esIngreso = $cantidad >= 0;
                                ?>

                                <tr>

                                    <!-- <td class="text-nowrap">
                                        <?= htmlspecialchars($registro["fecha"]) ?>
                                    </td> -->

                                    <td>
                                        <?= htmlspecialchars($registro["concepto"] ?? "Sin concepto") ?>
                                    </td>

                                    <td class="text-end text-nowrap fw-bold
                                        <?= $esIngreso ? 'text-success' : 'text-danger' ?>">

                                        <?= $esIngreso ? '+' : '-' ?>
                                        $<?= number_format(abs($cantidad), 2, ',', '.') ?>

                                    </td>

                                    <td class="text-center text-nowrap">

                                        <a href="editar.php?id=<?= (int)$registro["id"] ?>"
                                           class="btn btn-sm btn-outline-primary"
                                           title="Editar">
                                            <i class="fa-solid fa-pen"></i>
                                        </a>

                                        <form action="eliminar.php"
                                              method="POST"
                                              class="d-inline"
                                              onsubmit="return confirm('¿Deseas eliminar este movimiento?');">

                                            <input type="hidden"
                                                   name="id"
                                                   value="<?= (int)$registro["id"] ?>">

                                            <button type="submit"
                                                    class="btn btn-sm btn-outline-danger"
                                                    title="Eliminar">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>

                                        </form>

                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        </tbody>

                    </table>

                </div>

            <?php endif; ?>

		<?php if ($totalPaginas > 1): ?>

		    <?php
		    // Calcular el grupo de cinco páginas.
		    $inicioGrupo = (int)(floor(($pagina - 1) / 5) * 5) + 1;
		    $finGrupo = min($inicioGrupo + 4, $totalPaginas);
		    ?>

		    <div class="p-3 border-top">

		        <nav aria-label="Paginación de movimientos">

		            <ul class="pagination justify-content-center flex-wrap mb-0">

		                <!-- Primera página -->
		                <li class="page-item <?= $pagina == 1 ? 'disabled' : '' ?>">
		                    <a class="page-link" href="?pagina=1" aria-label="Primera página">
		                        <i class="fa-solid fa-angles-left"></i>
		                    </a>
		                </li>

		                <!-- Página anterior -->
		                <li class="page-item <?= $pagina == 1 ? 'disabled' : '' ?>">
		                    <a class="page-link"
		                       href="?pagina=<?= max(1, $pagina - 1) ?>"
		                       aria-label="Página anterior">
		                        <i class="fa-solid fa-angle-left"></i>
		                    </a>
		                </li>

		                <!-- Cinco páginas -->
		                <?php for ($i = $inicioGrupo; $i <= $finGrupo; $i++): ?>

		                    <li class="page-item <?= $pagina == $i ? 'active' : '' ?>">
		                        <a class="page-link" href="?pagina=<?= $i ?>">
		                            <?= $i ?>
		                        </a>
		                    </li>

		                <?php endfor; ?>

		                <!-- Página siguiente -->
		                <li class="page-item <?= $pagina == $totalPaginas ? 'disabled' : '' ?>">
		                    <a class="page-link"
		                       href="?pagina=<?= min($totalPaginas, $pagina + 1) ?>"
		                       aria-label="Página siguiente">
		                        <i class="fa-solid fa-angle-right"></i>
		                    </a>
		                </li>

		                <!-- Última página -->
		                <li class="page-item <?= $pagina == $totalPaginas ? 'disabled' : '' ?>">
		                    <a class="page-link"
		                       href="?pagina=<?= $totalPaginas ?>"
		                       aria-label="Última página">
		                        <i class="fa-solid fa-angles-right"></i>
		                    </a>
		                </li>

		            </ul>

		        </nav>

		    </div>

		<?php endif; ?>


        </div>
    </div>

</main>

<script src="/compartido/bootstrap/js/bootstrap.bundle.min.js"></script>

</body>
</html>
