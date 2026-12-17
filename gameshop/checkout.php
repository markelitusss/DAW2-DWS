<?php 
    declare(strict_types=1);
    require_once 'includes/inicio.php';

    // ── 1. PROTEGER
    requerirLogin('checkout.php');

    $lineas = lineasCarrito();
    $totales = totalesCarrito($lineas);

    if (empty($lineas)) {
        guardarMensaje('info', 'Tu carrito está vacío.');
        header('Location: carrito.php');
        exit;
    }

    $usuario = usuarioActual();
    $errores = [];
    $envio = [
        'nombre' => $usuario['nombre'], 
        'direccion' => '',
        'cp' => '',
        'ciudad' => '',
    ];

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        exigirCsrf("checkout.php");
        
        foreach (array_keys($envio) as $campo) {
            $envio[$campo] = trim((string) ($_POST[$campo] ?? ''));
        }

        if (mb_strlen($envio["nombre"]) < 2) {
            $errores["nombre"] = "Escribe el nombre de quien recibe el pedido";
        }
        if (mb_strlen($envio["direccion"]) < 5) {
            $errores["direccion"] = "Escribe la dirección completa";
        }
        if (mb_strlen($envio["cp"]) !== 5) {
            $errores["cp"] = "El código postal tiene 5 cifras";
        }
        if (mb_strlen($envio["ciudad"]) < 2) {
            $errores["ciudad"] = "Escribe la ciudad";
        }

        if (empty($errores)) {
            try {
                $pedidoId = crearPedido($usuario['id'], $lineas, $totales, $envio);
            } 
            catch (PDOException $e) {
                error_log('Error al guardar el pedido: ' . $e->getMessage());
                guardarMensaje('danger', 'No hemos podido guardar tu pedido. Inténtalo de nuevo.');
                header('Location: carrito.php');
                exit;
            } 
            catch (RuntimeException $e) {
                guardarMensaje('warning', $e->getMessage() . ' Revisa tu carrito.');
                header('Location: carrito.php');
                exit;
            }

            vaciarCarrito();
            guardarMensaje('success', '¡Gracias por tu compra! Tu pedido se ha registrado correctamente.');
            header('Location: pedido.php?id=' . $pedidoId);
            exit;
        }
    }

    $title = 'Finalizar compra';
    require_once 'includes/header.php';
?>

<main class="container">
    <div class="row mt-5">
        <div class="col-6">
            <h2 class="text-center">Datos del envío</h2>
            <form action="checkout.php" method="POST">
                <?= campoCsrf() ?>
                <label for="nombre" class="form-label">Nombre</label>
                <input type="text" name="nombre" class="form-control <?= isset($errores["nombre"]) ? "is-invalid" : "" ?>" value="<?= e($envio['nombre']) ?>">
                <div class="invalid-feedback">
                    <?= isset($errores["nombre"]) ? $errores["nombre"] : "" ?>
                </div>
                <label for="direccion" class="form-label mt-3">Dirección</label>
                <input type="text" name="direccion" class="form-control <?= isset($errores["direccion"]) ? "is-invalid" : "" ?>" value="<?= e($envio['direccion']) ?>">
                <div class="invalid-feedback">
                    <?= isset($errores["direccion"]) ? $errores["direccion"] : "" ?>
                </div>
                <label for="cp" class="form-label mt-3">C. P.</label>
                <input type="text" name="cp" class="form-control <?= isset($errores["cp"]) ? "is-invalid" : "" ?>" value="<?= e($envio['cp']) ?>">
                <div class="invalid-feedback">
                    <?= isset($errores["cp"]) ? $errores["cp"] : "" ?>
                </div>
                <label for="ciudad" class="form-label mt-3">Ciudad</label>
                <input type="text" name="ciudad" class="form-control <?= isset($errores["ciudad"]) ? "is-invalid" : "" ?>" value="<?= e($envio['ciudad']) ?>">
                <div class="invalid-feedback">
                    <?= isset($errores["ciudad"]) ? $errores["ciudad"] : "" ?>
                </div>
                <button type="submit" class="btn btn-primary d-block mx-auto mt-3 w-100">Confirmar pedido · <?= precio_formateado($totales["total"]) ?></button>
            </form>
        </div>
        <div class="col-6">
            <h2 class="text-center">Pedido</h2>
            <div class="card card-body">
                <?php foreach($lineas as $linea) { ?>
                    <div class="d-flex">
                        <span><?= $linea["cantidad"] ?> x <?= $linea["producto"]?></span>
                        <span class="ms-auto"><?= precio_formateado($linea["subtotal"]) ?></span>
                    </div>
                <?php } ?>
                <div class="mt-4">
                    <div class="d-flex fw-bold">
                        <span>Envío</span>
                        <span class="ms-auto <?= $totales["envio"] === 0 ? "text-success" : "" ?>"><?= $totales["envio"] === 0 ? "Gratis" : "4.95 €" ?></span>
                    </div>
                    <div class="d-flex fw-bold">
                        <span class="fs-4">Total</span>
                        <span class="ms-auto fs-4"><?= precio_formateado($totales["total"]) ?></span>
                    </div>
                    <small class="text-muted">(IVA incluido)</small>
                </div>
            </div>
        </div>
    </div>
</main>
<?php require_once 'includes/footer.php'; ?>