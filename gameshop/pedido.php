<?php
    declare(strict_types=1);
    require_once 'includes/inicio.php';

    requerirLogin('catalogo.php');

    $id = filter_var($_GET["id"], FILTER_VALIDATE_INT);

    if (isset($id)) {
        $pedido = obtenerPedido($id, usuarioActual()['id']);
    }

    if ($pedido === null) {
        guardarMensaje("danger", "Ese pedido no existe");
        header('Location: catalogo.php');
        exit;
    }

    unset($_SESSION['ultimo_pedido']);
    $title = 'Pedido confirmado';
    require_once 'includes/header.php';
?>

    <div class="text-center py-4">
        <div class="display-4 mb-2">✅</div>
        <h1 class="h3">¡Gracias por tu compra, <?=
        e($pedido["nombre"]) ?>!</h1>
        <p class="lead mb-1">Número de pedido: <strong><?=
        "GS-" . numeroPedido($pedido['id']) ?></strong></p>
        <p class="text-muted">Fecha de compra: <?= formatearFecha($pedido["creado"]) ?></p>
        <p class="mb-0 text-center text-capitalize fw-bold <?= $pedido["estado"] === "pendiente" ? "text-warning" : "text-success"?> <?= $pedido["estado"] === "cancelado" ? "text-danger" : "" ?>"><?= $pedido["estado"] ?></p>
    </div>
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h2 class="h6 text-uppercase text-muted">Has comprado</h2>
                    <ul class="list-unstyled">
                    <?php foreach ($pedido['lineas'] as $l): ?>
                        <li class="d-flex justify-content-between">
                            <span><?= $l['cantidad'] ?> x <?= e($l['nombre']) ?></span>
                            <span><?= precio_formateado($l['subtotal']) ?></span>
                        </li>
                    <?php endforeach; ?>
                    </ul>
                    <p class="text-muted"><?= $pedido["gastos_envio"] === 0 ? "Envio gratuito" : "+4.95€ de gastos de envio" ?></p>
                    <p class="d-flex justify-content-between fw-bold bordertop pt-2">
                        <span>Total pagado</span><span><?= precio_formateado((float) $pedido['total']) ?></span>
                    </p>
                    <h2 class="h6 text-uppercase text-muted mt-4">Lo enviaremos a</h2>
                    <address class="mb-0">
                    <?= e($pedido['nombre']) ?><br>
                    <?= e($pedido['direccion']) ?><br>
                    <?= e($pedido['cp']) ?> <?=e($pedido['ciudad']) ?>
                    </address>
                </div>
            </div>
        <a href="catalogo.php" class="btn btn-primary w-100 mt-3">Seguir
        comprando</a>
        </div>
    </div>
<?php require_once 'includes/footer.php'; ?>
