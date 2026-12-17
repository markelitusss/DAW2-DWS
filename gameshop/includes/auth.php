<?php 
    function usuarioActual(): ?array {
        return $_SESSION['usuario'] ?? null;
    }

    function iniciarSesion(array $usuario): void {
        session_regenerate_id(true);
        renovarCsrf();
        $_SESSION["usuario"] = ["id" => $usuario["id"], "nombre" => $usuario["nombre"], "email" => $usuario["email"], "rol" => $usuario["rol"]];
    }

    function cerrarSesion(): void {
        $_SESSION = [];
        setcookie(session_name(), '', [
            'expires' => time() - 3600,
            'path' => '/',
            'httponly' => true, 
            'samesite' => 'Lax',
            'secure' => isset($_SERVER['HTTPS']),
        ]);

        session_destroy();
    }

    function requerirLogin(string $paginaActual): void {
        if (usuarioActual() === null) {
            guardarMensaje('warning', 'Inicia sesión para continuar.');
            header('Location: login.php?volver=' . urlencode($paginaActual));
            exit;
        }
    }

    function destinoSeguro(string $volver): string {
        return in_array($volver, PAGINAS_VOLVER, true) ? $volver : 'catalogo.php';
    }

    function requerirInvitado(): void {
        if (!is_null(usuarioActual())) {
            header("Location: catalogo.php");
            exit;
        }
    }
?>