<?php

require_once __DIR__ . '/../config/cors.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/helpers.php';

requireMethod('POST');

$nombreUsuario = sanitizarTexto($_POST['nombre_de_usuario'] ?? '');
$password = (string)($_POST['password'] ?? '');

if ($nombreUsuario === '' || mb_strlen($nombreUsuario) < 3 || mb_strlen($nombreUsuario) > 50) {
    jsonResponse([
        'success' => false,
        'message' => 'El nombre de usuario debe tener entre 3 y 50 caracteres.'
    ]);
}

if (mb_strlen($password) < 6) {
    jsonResponse([
        'success' => false,
        'message' => 'La contraseña debe tener al menos 6 caracteres.'
    ]);
}

$pdo = getDatabaseConnection();

try {
    $checkStmt = $pdo->prepare(
        "SELECT id FROM usuarios WHERE nombre_de_usuario = :nombre_de_usuario LIMIT 1"
    );
    $checkStmt->execute([':nombre_de_usuario' => $nombreUsuario]);

    if ($checkStmt->fetch()) {
        jsonResponse([
            'success' => false,
            'message' => 'El nombre de usuario ya está registrado.'
        ]);
    }

    $fotoUrl = null;
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] !== UPLOAD_ERR_NO_FILE) {
        $subida = procesarSubidaImagen($_FILES['foto'], 'usuarios');
        if (!$subida['ok']) {
            jsonResponse([
                'success' => false,
                'message' => $subida['message']
            ]);
        }
        $fotoUrl = $subida['url'];
    }

    $passwordHash = password_hash($password, PASSWORD_DEFAULT);

    $insertStmt = $pdo->prepare(
        "INSERT INTO usuarios (nombre_de_usuario, password, foto)
         VALUES (:nombre_de_usuario, :password, :foto)"
    );
    $insertStmt->execute([
        ':nombre_de_usuario' => $nombreUsuario,
        ':password' => $passwordHash,
        ':foto' => $fotoUrl
    ]);

    jsonResponse([
        'success' => true,
        'message' => 'Usuario registrado correctamente.'
    ]);
} catch (PDOException $e) {
    if (!empty($fotoUrl)) {
        eliminarImagenPorUrl($fotoUrl, 'usuarios');
    }
    jsonResponse([
        'success' => false,
        'message' => 'Error interno al registrar el usuario.'
    ], 500);
}

