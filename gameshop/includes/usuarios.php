<?php
declare(strict_types=1);

function buscarUsuarioPorEmail(string $email): ?array {
    $stmt = db()->prepare('SELECT id, nombre, email, password, rol FROM usuarios WHERE email =:email');
    $stmt->execute([':email' => mb_strtolower(trim($email))]);
    $usuario = $stmt->fetch();
    return $usuario === false ? null : $usuario;
}

function crearUsuario(string $nombre, string $email, string $password): array {
    $usuario = [
        'nombre' => trim($nombre),
        'email' => mb_strtolower(trim($email)),
        'password' => password_hash($password, PASSWORD_DEFAULT),
        'rol' => 'cliente',
    ];
    $stmt = db()->prepare("INSERT INTO usuarios (nombre, email, password, rol) VALUES (:nombre, :email, :password, :rol)");
    $stmt->execute([":nombre" => $usuario["nombre"], ":email" => $usuario["email"], "password" => $usuario["password"], ":rol" => $usuario["rol"]]);

    $usuario['id'] = (int) db()->lastInsertId();
    return $usuario;
}

function actualizarHash(int $id, string $password) {
    $stmt = db()->prepare("UPDATE usuarios SET password = :password WHERE id = :id");
    $stmt->execute([":password" => $password, ":id" => $id]);
}

function validarRegistro(string $nombre, string $email, string $password, string $password2): array {
    $errores = [];
    
    if (mb_strlen(trim($nombre)) < 2 || mb_strlen(trim($nombre)) > 50) {
        $errores["nombre"] = "El nombre debe tener entre 2 y 50 caracteres.";
    }
    if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        $errores["email"] = "Escribe un email válido.";
    }
    if (!is_null(buscarUsuarioPorEmail($email))) {
        $errores["email"] = "Ya existe una cuenta con ese email.";
    }
    if (mb_strlen($password) < 8) {
        $errores["password"] = "La contraseña debe tener al menos 8 caracteres.";
    }
    if (mb_strlen($password) > 72) {
        $errores["password"] = "La contraseña no puede superar los 72 caracteres.";
    }
    if (!preg_match("/[a-zA-Z][0-9]/", $password)) {
        $errores["password"] = "La contraseña debe tener al menos una letra y un número.";
    }
    if ($password !== $password2) {
        $errores["password2"] = "Las contraseñas no coinciden.";
    }

    return $errores;
}


assert(validarRegistro('Ana', 'ana@test.es', 'secreto123', 'secreto123')
=== []);
assert(isset(validarRegistro('A', 'ana@test.es', 'secreto123',
'secreto123')['nombre']));
assert(isset(validarRegistro('Ana', 'ana@', 'secreto123',
'secreto123')['email']));
assert(isset(validarRegistro('Ana', 'ana@test.es', 'corta1',
'corta1')['password']));
assert(isset(validarRegistro('Ana', 'ana@test.es', 'sololetras',
'sololetras')['password']));
assert(isset(validarRegistro('Ana', 'ana@test.es', 'secreto123',
'secreto124')['password2']));

?>