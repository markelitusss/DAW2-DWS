<?php 
    declare(strict_types=1);

    function tokenCsrf(): string {
        if (empty($_SESSION["csrf"])) {
            $_SESSION["csrf"] = bin2hex(random_bytes(32));
        }

        return $_SESSION["csrf"];
    }

    function campoCsrf(): string {
        return '<input type="hidden" name="csrf" value="' . tokenCsrf() . '">';
    }

    function csrfValido(): bool {
        $csrfPost = $_POST["csrf"] ?? null;
        return is_string($csrfPost) && isset($_SESSION["csrf"]) && hash_equals($csrfPost, $_SESSION["csrf"]);
    }

    function renovarCsrf(): void {
        $_SESSION["csrf"] = bin2hex(random_bytes(32));
    }

    function exigirCsrf(string $volverA): void {
        if (!csrfValido()) {
            guardarMensaje('danger', 'El formulario ha caducado o no es válido. Inténtalo de nuevo.');

            header('Location: ' . $volverA);
            exit;
        }
    }
?>