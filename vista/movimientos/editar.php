
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Editar movimiento | Control financiero</title>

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

        <a href="/proyectos/control_financiero/controlador/movimientos/listar.php"
           class="btn btn-outline-light btn-sm">
            <i class="fa-solid fa-arrow-left me-1"></i>
            Volver
        </a>
    </div>
</nav>

<main class="container contenido">

    <div class="mb-4">
        <h1 class="fw-bold">Editar movimiento</h1>
        <p class="text-secondary">
            Modifica la información del movimiento seleccionado.
        </p>
    </div>

    <div class="card formulario-card">
        <div class="card-body p-4">

            <form method="POST"
                  action="../../controlador/movimientos/editar.php"
                  id="formMovimiento">

                <input type="hidden"
                       name="id"
                       value="<?= htmlspecialchars($registro["id"]) ?>">

                <div class="mb-4">
                    <label for="concepto" class="form-label fw-semibold">
                        Concepto
                    </label>

                    <input type="text"
                           class="form-control form-control-lg"
                           id="concepto"
                           name="concepto"
                           maxlength="255"
                           value="<?= htmlspecialchars($registro["concepto"] ?? "") ?>"
                           placeholder="Ej. Venta de huevos">
                </div>

                <div class="mb-4">
                    <label for="cantidad" class="form-label fw-semibold">
                        Cantidad
                    </label>

                    <div class="input-group input-group-lg">

                        <span class="input-group-text text-white"
                              id="simboloMoneda">
                            $
                        </span>

                        <input type="text"
                               class="form-control"
                               id="cantidad"
                               name="cantidad"
                               inputmode="decimal"
                               autocomplete="off"
                               required>
                    </div>

                    <div class="form-text">
                        Valores positivos para ingresos y negativos para gastos.
                        Usa coma para los decimales.
                    </div>
                </div>

                <div class="d-grid gap-2">

                    <button type="submit" class="btn btn-primary btn-lg">
                        <i class="fa-solid fa-floppy-disk me-2"></i>
                        Guardar cambios
                    </button>

                    <a href="../../controlador/movimientos/listar.php"
                       class="btn btn-outline-secondary">
                        Cancelar
                    </a>

                </div>

            </form>

        </div>
    </div>

</main>

<script src="/compartido/bootstrap/js/bootstrap.bundle.min.js"></script>

<script>
const cantidad = document.getElementById("cantidad");
const simbolo = document.getElementById("simboloMoneda");
const formulario = document.getElementById("formMovimiento");

const cantidadOriginal = <?= json_encode((float)$registro["cantidad"]) ?>;

function formatearCantidad(valor) {

    const negativo = valor.startsWith("-");

    valor = valor.replace(/[^0-9,]/g, "");

    const partes = valor.split(",");

    let entero = partes[0];
    let decimal = partes.length > 1 ? partes.slice(1).join("") : null;

    entero = entero.replace(/\./g, "");

    if (entero !== "") {
        entero = entero.replace(/\B(?=(\d{3})+(?!\d))/g, ".");
    }

    let resultado = (negativo ? "-" : "") + entero;

    if (decimal !== null) {
        resultado += "," + decimal;
    }

    return resultado;
}

function actualizarColor() {

    if (cantidad.value.startsWith("-")) {

        simbolo.classList.remove("bg-success");
        simbolo.classList.add("bg-danger");

    } else {

        simbolo.classList.remove("bg-danger");
        simbolo.classList.add("bg-success");
    }
}

function cargarCantidadOriginal() {

    const valor = Math.abs(cantidadOriginal)
        .toFixed(2)
        .replace(".", ",");

    cantidad.value = (cantidadOriginal < 0 ? "-" : "") + valor;

    cantidad.value = formatearCantidad(cantidad.value);

    actualizarColor();
}

cantidad.addEventListener("input", function () {

    cantidad.value = formatearCantidad(cantidad.value);
    actualizarColor();

});

formulario.addEventListener("submit", function () {

    let valor = cantidad.value;

    valor = valor.replace(/\./g, "");
    valor = valor.replace(",", ".");

    cantidad.value = valor;

});

cargarCantidadOriginal();
</script>

</body>
</html>
