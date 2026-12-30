<?php
require_once 'clases/Prestamo.php';

$resultado = null;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $monto = $_POST['monto'] ?? '';
    $tasa = $_POST['tasa'] ?? '';
    $plazo = $_POST['plazo'] ?? '';

    if ($monto === '' || $tasa === '' || $plazo === '') {
        $error = 'Todos los campos son obligatorios.';
    } elseif (
        !is_numeric($monto) ||
        !is_numeric($tasa) ||
        !ctype_digit((string)$plazo)
    ) {
        $error = 'Ingrese valores numéricos válidos.';
    } elseif (
        !is_finite((float)$monto) ||
        !is_finite((float)$tasa) ||
        (float)$monto <= 0 ||
        (float)$tasa <= 0 ||
        (int)$plazo <= 0
    ) {
        $error = 'Los valores deben ser mayores que cero.';
    } elseif (
        (float)$monto > 1000000000 ||
        (float)$tasa > 100 ||
        (int)$plazo > 600
    ) {
        $error = 'Los valores ingresados superan los límites permitidos.';
    } else {
        $prestamo = new Prestamo(
            (float)$monto,
            (float)$tasa,
            (int)$plazo
        );

        $resultado = $prestamo->obtenerResumen();
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculadora de Préstamos</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>

    <div class="contenedor">

        <header>
            <h1>Calculadora de Préstamos</h1>
            <p>Calcula tus cuotas e intereses de manera fácil, sencilla y para toda la familia XD.</p>
        </header>

        <main>

            <section class="formulario">
                <h2>Datos del préstamo</h2>

                <?php if ($error): ?>
                    <div class="mensaje error">
                        <?= htmlspecialchars($error) ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="">

                    <label for="monto">Monto del préstamo ($)</label>
                    <input
                        type="number"
                        id="monto"
                        name="monto"
                        min="0.01"
                        max="1000000000"
                        step="0.01"
                        placeholder="Ejemplo: 5000"
                        value="<?= htmlspecialchars($_POST['monto'] ?? '') ?>"
                        required
                    >

                    <label for="tasa">Tasa de interés anual (%)</label>
                    <input
                        type="number"
                        id="tasa"
                        name="tasa"
                        min="0.01"
                        max="100"
                        step="0.01"
                        placeholder="Ejemplo: 16"
                        value="<?= htmlspecialchars($_POST['tasa'] ?? '') ?>"
                        required
                    >

                    <label for="plazo">Plazo del préstamo (meses)</label>
                    <input
                        type="number"
                        id="plazo"
                        name="plazo"
                        min="1"
                        max="600"
                        step="1"
                        placeholder="Ejemplo: 12"
                        value="<?= htmlspecialchars($_POST['plazo'] ?? '') ?>"
                        required
                    >

                    <button type="submit">Calcular préstamo</button>

                </form>
            </section>

            <?php if ($resultado !== null): ?>

                <section class="resultados">
                    <h2>Resultados del préstamo</h2>

                    <div class="resultado-item">
                        <span>Monto solicitado</span>
                        <strong>$<?= number_format($resultado['monto'], 2) ?></strong>
                    </div>

                    <div class="resultado-item">
                        <span>Interés generado</span>
                        <strong>$<?= number_format($resultado['interes'], 2) ?></strong>
                    </div>

                    <div class="resultado-item">
                        <span>Total a pagar</span>
                        <strong>$<?= number_format($resultado['total'], 2) ?></strong>
                    </div>

                    <div class="resultado-item destacado">
                        <span>Cuota mensual aproximada</span>
                        <strong>$<?= number_format($resultado['cuota'], 2) ?></strong>
                    </div>

                </section>

            <?php endif; ?>

        </main>

        <footer>
            <p>Calculadora de Préstamos</p>
        </footer>

    </div>

</body>
</html>
