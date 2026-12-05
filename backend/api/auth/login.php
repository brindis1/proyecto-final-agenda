<?php

require_once __DIR__ . '/../config/cors.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/helpers.php';

requireMethod('POST');

$data = getJsonBody();
$nombreUsuario = sanitizarTexto($data['nombre_de_usuario'] ?? '');
$password = (string)($data['password'] ?? '');

if ($nombreUsuario === '' || $password === '') {
    jsonResponse([
        'success' => false,
        'message' => 'Debes ingresar nombre de usuario y contraseña.'
    ]);
}

$pdo = getDatabaseConnection();

try {
    $stmt = $pdo->prepare(
        "SELECT id, nombre_de_usuario, password, foto
         FROM usuarios
         WHERE nombre_de_usuario = :nombre_de_usuario
         LIMIT 1"
    );
    $stmt->execute([':nombre_de_usuario' => $nombreUsuario]);
    $usuario = $stmt->fetch();

    if (!$usuario || !password_verify($password, $usuario['password'])) {
        jsonResponse([
            'success' => false,
            'message' => 'Usuario o clave incorrectos.'
        ]);
    }

    $token = bin2hex(random_bytes(32));

    $updateStmt = $pdo->prepare(
        "UPDATE usuarios
         SET token = :token,
             token_expiracion = DATE_ADD(NOW(), INTERVAL 24 HOUR)
         WHERE id = :id"
    );
    $updateStmt->execute([
        ':token' => $token,
        ':id' => (int)$usuario['id']
    ]);

    jsonResponse([
        'success' => true,
        'message' => 'Inicio de sesión exitoso',
        'token' => $token,
        'usuario' => [
            'id' => (int)$usuario['id'],
            'nombre_de_usuario' => $usuario['nombre_de_usuario'],
            'foto' => $usuario['foto'] ?? ''
        ]
    ]);
} catch (PDOException $e) {
    jsonResponse([
        'success' => false,
        'message' => 'Error interno al iniciar sesión.'
    ], 500);
}

