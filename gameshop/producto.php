<?php

declare(strict_types=1);
$title = "Producto";
require_once("includes/inicio.php");

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$producto = $id === false ? null : buscarProducto($id);
if ($producto === null) {
    http_response_code(404);
    $title = 'Producto no encontrado';
    require_once 'includes/header.php';
?>
    <main class="container">
        <h2 class="text-center mt-5">Ese juego no está en nuestro catálogo</h2>
        <a href="catalogo.php" class="d-block mx-auto w-25 mt-3 btn btn-primary">Volver al catálogo</a>
    </main>
<?php
    require_once 'includes/footer.php';
    exit;
}

require_once("includes/header.php");
?>
<main class="container my-4">

    <!-- BREADCRUMB -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="index.php">Inicio</a>
            </li>
            <li class="breadcrumb-item">
                <a href="catalogo.php">Catálogo</a>
            </li>
            <li class="breadcrumb-item active">
                <?= e($producto["nombre"]) ?>
            </li>
        </ol>
    </nav>

    <!-- FICHA: imagen izquierda (col-5) + datos derecha (col-7) -->
    <div class="row g-5 mb-5">

        <!-- Columna imagen -->
        <div class="col-md-5">
            <div class="bg-light rounded-3 d-flex align-items-center
                      justify-content-center position-relative"
                style="height: 320px; font-size: 7rem;">
                <?= e($producto["emoji"]) ?>
                <!-- Badge oferta si aplica -->
                <?php if ($producto["descuento"] > 0) { ?>
                <span class="position-absolute top-0 end-0 m-3
                             badge text-bg-danger fs-6">
                    <?= $producto["descuento"] === 0 ? "" : $producto["descuento"] . " %" ?>
                </span>
                <?php } ?>
            </div>
        </div>

        <!-- Columna datos -->
        <div class="col-md-7">

            <!-- Badge plataforma + género -->
            <div class="d-flex gap-2 mb-2">
                <span class="badge text-bg-success"><?= e($producto["plataforma"]) ?></span>
                <span class="badge text-bg-secondary">
                    <?= e($producto["genero"]); ?>
                </span>
                <?php if ($producto["destacado"] === true) { ?>
                <span class="badge text-bg-warning">
                    Destacadp
                </span>
                <?php } ?>
            </div>

            <!-- Título -->
            <h1 class="h2 fw-semibold mb-2">
                <?= e($producto["nombre"]) ?>
            </h1>

            <!-- Estrellas -->
            <div class="text-warning fs-5 mb-3">
                <?php
                $stars = match ($producto["valoracion"]) {
                    1 => "★☆☆☆☆",
                    2 => "★★☆☆☆",
                    3 => "★★★☆☆",
                    4 => "★★★★☆",
                    5 => "★★★★★"
                };

                echo $stars
                ?>
                <small class="text-muted fs-6 ms-1">
                    <?= "(" . $producto["valoracion"] . "/5)" ?>
                </small>
            </div>

            <p>
                Lanzamiento: <?= formatearFecha($producto["lanzamiento"]) ?>
            </p>

            <!-- Descripción -->
            <p class="text-muted mb-4">
                <?= e($producto["descripcion"]) ?>
            </p>

            <!-- Bloque de precio -->
            <div class="mb-4">
                <span class="fs-3 fw-bold text-primary">
                    <?= precio_formateado($producto["precio"]) ?>
                </span>
                
                <?php if ($producto["descuento"] > 0) {?>
                <span class="fs-5 text-muted text-decoration-line-through ms-2">
                    <?= precio_formateado($producto["precio"] * (100 - $producto["descuento"]) / 100) ?>
                </span>
                <span class="badge text-bg-danger ms-2">
                    <?= "Ahorras " . precio_formateado($producto["precio"] * ($producto["descuento"] / 100)) ?>
                </span>
                <?php } ?>
            </div>

            <p class="<?= estadoStock($producto["stock"]) === "Agotado" ? "text-danger fw-bold" : "text-muted"?>"><?= estadoStock($producto["stock"]) ?></p>

            <!-- Versión UD2: enlace GET -->
            <?php 
              if ($producto["stock"] > 0) {
                ?>
                <form action="carrito.php" method="post">
                  <?= campoCsrf() ?>
                  <input type="hidden" name="accion" value="agregar">
                  <input type="hidden" name="id" value="<?= $juego["id"] ?>">
                  <select name="cantidad" class="form-select d-inline w-25 me-5">
                    <?php for ($i = 1; $i <= min($producto["stock"], MAX_POR_PRODUCTO); $i++) { ?>
                        <option value="<?= $i ?>"><?= $i ?></option>
                    <?php } ?>
                  </select>
                  <button type="submit" class="btn btn-lg btn-primary">+ Carrito</button>
                </form>
            <?php } ?>

            <a href="catalogo.php" class="btn btn-outline-secondary mt-3">
                ← Volver al catálogo
            </a>

            <!-- Aviso de envío gratis -->
            <?php if ($producto["precio"] * (100 - $producto["descuento"]) / 100 >= ENVIO_GRATIS_DESDE) { ?>
            <div class="alert alert-success d-flex align-items-center mt-3 py-2">
                Envio gratis incluido
            </div>
            <?php } else { ?>
            <div class="alert alert-light d-flex align-items-center mt-3 py-2">
                🚚 Añade <strong>&nbsp;
                    <?= precio_formateado(ENVIO_GRATIS_DESDE - precioFinal($producto)) ?>
                </strong>&nbsp; más para envío gratis
            </div>
            <?php } ?>
        </div>
    </div>
    <!-- fin row ficha -->


    <!-- PRODUCTOS RELACIONADOS -->
    <section class="mt-2 mb-5">

        <h4 class="mb-3">
            También te puede interesar
            <small class="text-muted fs-6">
                — más juegos de Aventuras
            </small>
        </h4>

        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-3">
            <div class="col">
                <div class="card h-100 shadow-sm">

                    <div class="card-img-top bg-light d-flex align-items-center
                              justify-content-center fs-2 position-relative"
                        style="height: 90px;">
                        🕷️
                        <div class="position-absolute top-0 start-0 m-1">
                            <span class="badge text-bg-primary">PS5</span>
                        </div>
                    </div>

                    <div class="card-body d-flex flex-column">
                        <h6 class="card-title mb-1">
                            Marvel's Spider-Man 2
                        </h6>
                        <div class="text-warning small">
                            ★★★★★
                        </div>
                        <div class="mt-auto pt-2 d-flex justify-content-between align-items-center">
                            <span class="fw-semibold text-primary">
                                49,99 €
                            </span>
                            <a href="#"
                                class="btn btn-sm btn-outline-primary">
                                Ver ficha
                            </a>
                        </div>
                    </div>

                </div>
            </div>
            <div class="col">
                <div class="card h-100 shadow-sm">

                    <div class="card-img-top bg-light d-flex align-items-center
                              justify-content-center fs-2 position-relative"
                        style="height: 90px;">
                        🧙
                        <div class="position-absolute top-0 start-0 m-1">
                            <span class="badge text-bg-warning">PC</span>
                        </div>
                    </div>

                    <div class="card-body d-flex flex-column">
                        <h6 class="card-title mb-1">
                            Hogwarts Legacy
                        </h6>
                        <div class="text-warning small">
                            ★★★★☆
                        </div>
                        <div class="mt-auto pt-2 d-flex justify-content-between align-items-center">
                            <span class="fw-semibold text-primary">
                                34,99 €
                            </span>
                            <a href="#"
                                class="btn btn-sm btn-outline-primary">
                                Ver ficha
                            </a>
                        </div>
                    </div>

                </div>
            </div>

        </div>

    </section>
</main>

<!-- 5.- Sección Footer-->
<?php
require_once("includes/footer.php");
?>