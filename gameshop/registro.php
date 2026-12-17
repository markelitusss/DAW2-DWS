<?php
    declare(strict_types=1);
    require_once 'includes/inicio.php';

    requerirInvitado();

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
      $_SESSION["csrf"] = bin2hex(random_bytes(32));
    }

    $errores = [];
    $datos = ['nombre' => '', 'email' => ''];

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        exigirCsrf("registro.php");

        if (!isset($_SESSION["csrf"]) && !isset($_POST["csrf"]) && $_SESSION["csrf"] !== $_POST["csrf"]) {
          header("Location: registro.php");
          exit;
        }

        $datos['nombre'] = trim((string) ($_POST['nombre'] ?? ''));
        $datos['email'] = trim((string) ($_POST['email'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');
        $password2 = (string) ($_POST['password2'] ?? '');

        $errores = validarRegistro($datos['nombre'], $datos['email'], $password, $password2);

        if (empty($errores)) {
          try {
            crearUsuario($datos['nombre'], $datos['email'], $password);
            guardarMensaje('success', 'Cuenta creada. Ya puedes iniciar sesión.');
            header('Location: login.php');
            exit;
          } catch (PDOException $e) {
            if ($e->getCode() !== '23000') {
              throw $e;
            }
            $errores['email'] = 'Ya existe una cuenta con ese email.';
          }
        }

    }

$title = "Crear cuenta";
require_once("includes/header.php");

?>

<main class="container my-4">
  <div class="row justify-content-center">
    <div class="col-md-5 col-lg-4">
      <div class="card shadow-sm">
        <div class="card-body p-4">
          <h2 class="h4 mb-4 text-center">Registro</h2>

          <form method="POST" action="registro.php">
            <?= campoCsrf() ?>
            
            <div class="mb-3">
              <label for="nombre" class="form-label">Nombre</label>
              <input 
                type="text" 
                class="form-control <?= isset($errores["nombre"]) ? "is-invalid" : "" ?>" 
                id="nombre" 
                name="nombre"
                value="<?= isset($datos["nombre"]) ? htmlspecialchars($datos["nombre"]) : "" ?>" 
                autofocus 
                required>
              <div class="invalid-feedback">
                <?= isset($errores["nombre"]) ? $errores["nombre"] : "" ?>
              </div>
            </div>
            

            <div class="mb-3">
              <label for="email" class="form-label">Email</label>
              <input
                type="email"
                id="email"
                name="email"
                class="form-control <?= isset($errores["email"]) ? "is-invalid" : "" ?>"
                autocomplete="new-password"
                value="<?= isset($datos["email"]) ? htmlspecialchars($datos["email"]) : "" ?>"
                required />
              <div class="invalid-feedback">
                <?= isset($errores["email"]) ? $errores["email"] : "" ?>
              </div>
            </div>

            <div class="mb-4">
              <label for="password" class="form-label">Contraseña</label>
              <input
                type="password"
                id="password"
                name="password"
                class="form-control <?= isset($errores["password"]) ? "is-invalid" : "" ?>"
                autocomplete="new-password"
                required />
              <div class="invalid-feedback">
                <?= isset($errores["password"]) ? $errores["password"] : "" ?>
              </div>
            </div>

            <div class="mb-4">
              <label for="password2" class="form-label">Repite contraseña</label>
              <input
                type="password"
                id="password2"
                name="password2"
                class="form-control <?= isset($errores["password2"]) ? "is-invalid" : "" ?>"
                required />
              <div class="invalid-feedback">
                <?= isset($errores["password2"]) ? $errores["password2"] : "" ?>
              </div>
            </div>

            <button type="submit" class="btn btn-primary w-100">
              Entrar
            </button>
          </form>
          </p>
        </div>
      </div>
    </div>
  </div>
</main>

<?php
require_once("includes/footer.php");
?>