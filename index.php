
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Control financiero</title>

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
        <a class="navbar-brand fw-bold" href="index.php">
            <i class="fa-solid fa-wallet me-2"></i>
            Control financiero
        </a>
    </div>
</nav>

<main class="container contenido">

    <header class="text-center mb-5">
        <h1 class="fw-bold">Panel principal</h1>
        <p class="text-secondary">
            Administra tus movimientos, cuentas y cortes financieros.
        </p>
    </header>

    <div class="row g-4">

        <!-- Movimientos -->
        <div class="col-12 col-md-6 col-lg-4">
            <a href="controlador/movimientos/listar.php"
               class="enlace-tarjeta">

                <div class="card card-menu h-100 text-center">
                    <div class="card-body p-4">

                        <div class="icono-tarjeta">
                            <i class="fa-solid fa-money-bill-transfer"></i>
                        </div>

                        <h5 class="card-title fw-bold mt-3">
                            Movimientos
                        </h5>

                        <p class="text-secondary mb-0">
                            Consulta y administra los ingresos y gastos
                            de tu negocio.
                        </p>

                    </div>
                </div>

            </a>
        </div>

        <!-- Cuentas -->
        <div class="col-12 col-md-6 col-lg-4">
            <a href="controlador/cuentas/listar.php"
               class="enlace-tarjeta">

                <div class="card card-menu h-100 text-center">
                    <div class="card-body p-4">

                        <div class="icono-tarjeta">
                            <i class="fa-solid fa-building-columns"></i>
                        </div>

                        <h5 class="card-title fw-bold mt-3">
                            Cuentas bancarias
                        </h5>

                        <p class="text-secondary mb-0">
                            Consulta y administra tus cuentas
                            y sus saldos actuales.
                        </p>

                    </div>
                </div>

            </a>
        </div>

        <!-- Cortes -->
        <div class="col-12 col-md-6 col-lg-4">
            <a href="controlador/cortes/listar.php"
               class="enlace-tarjeta">

                <div class="card card-menu h-100 text-center">
                    <div class="card-body p-4">

                        <div class="icono-tarjeta">
                            <i class="fa-solid fa-chart-pie"></i>
                        </div>

                        <h5 class="card-title fw-bold mt-3">
                            Cortes financieros
                        </h5>

                        <p class="text-secondary mb-0">
                            Consulta el historial de cortes
                            y los resúmenes financieros.
                        </p>

                    </div>
                </div>

            </a>
        </div>

	<!-- Cortes -->
	<div class="col-12 col-md-6 col-lg-4">
	    <a href="controlador/movimientos/gestion_archivos.php"
	       class="text-decoration-none text-dark enlace-tarjeta">

	        <div class="card card-menu h-100">
	            <div class="card-body text-center p-4">

	                <div class="mb-3">
	                    <i class="fa-solid fa-file-export fa-3x text-primary"></i>
	                </div>

	                <h5 class="card-title">
	                    Importar/Exportar
	                </h5>

	                <p class="card-text text-muted">
	                    Importa y exporta los movimientos de tu negocio.
	                </p>

	            </div>
	        </div>

	    </a>
	</div>

    </div>

</main>

<script src="/compartido/bootstrap/js/bootstrap.bundle.min.js"></script>

</body>
</html>
