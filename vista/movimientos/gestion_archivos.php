
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Importar / Exportar</title>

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

        <a class="navbar-brand fw-bold" href="../../index.php">
            <i class="fa-solid fa-wallet me-2"></i>
            Control financiero
        </a>

    </div>
</nav>

<main class="container contenido">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h1 class="fw-bold">Importar / Exportar</h1>

            <p class="text-secondary mb-0">
                Gestiona los archivos de movimientos de tu negocio.
            </p>
        </div>

        <a href="../../index.php" class="btn btn-outline-secondary">
            <i class="fa-solid fa-arrow-left me-1"></i>
            Volver
        </a>

    </div>

    <div class="row g-4">

        <!-- IMPORTAR -->
        <div class="col-12 col-md-6">

            <a href="importar.php" class="enlace-tarjeta">

                <div class="card card-menu h-100 text-center">

                    <div class="card-body p-4">

                        <div class="icono-tarjeta">
                            <i class="fa-solid fa-file-import"></i>
                        </div>

                        <h5 class="card-title fw-bold mt-3">
                            Importar movimientos
                        </h5>

                        <p class="text-secondary mb-0">
                            Registra movimientos desde archivos CSV
                            provenientes de Excel.
                        </p>

                    </div>

                </div>

            </a>

        </div>

        <!-- EXPORTAR -->
        <div class="col-12 col-md-6">

            <a href="exportar.php" class="enlace-tarjeta">

                <div class="card card-menu h-100 text-center">

                    <div class="card-body p-4">

                        <div class="icono-tarjeta">
                            <i class="fa-solid fa-file-export"></i>
                        </div>

                        <h5 class="card-title fw-bold mt-3">
                            Exportar movimientos
                        </h5>

                        <p class="text-secondary mb-0">
                            Descarga los movimientos registrados
                            en un archivo CSV.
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
