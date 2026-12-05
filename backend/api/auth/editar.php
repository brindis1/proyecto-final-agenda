<?php

require_once __DIR__ . '/../config/cors.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/helpers.php';
require_once __DIR__ . '/../config/auth.php';

requireMethod('POST');

$pdo = getDatabaseConnection();
$usuarioActual = autenticarUsuario($pdo);
$usuarioId = (int)$usuarioActual['id'];

$nombreUsuario = sanitizarTexto($_POST['nombre_de_usuario'] ?? '');
$password = (string)($_POST['password'] ?? '');

if ($nombreUsuario === '' || mb_strlen($nombreUsuario) < 3 || mb_strlen($nombreUsuario) > 50) {
    jsonResponse([
        'success' => false,
        'message' => 'El nombre de usuario debe tener entre 3 y 50 caracteres.'
    ]);
}

if ($password !== '' && mb_strlen($password) < 6) {
    jsonResponse([
        'success' => false,
        'message' => 'La nueva contraseña debe tener al menos 6 caracteres.'
    ]);
}

try {
    $checkStmt = $pdo->prepare(
        "SELECT id FROM usuarios
         WHERE nombre_de_usuario = :nombre_de_usuario AND id != :id
         LIMIT 1"
    );
    $checkStmt->execute([
        ':nombre_de_usuario' => $nombreUsuario,
        ':id' => $usuarioId
    ]);

    if ($checkStmt->fetch()) {
        jsonResponse([
            'success' => false,
            'message' => 'Ese nombre de usuario ya está en uso por otra cuenta.'
        ]);
    }

    $nuevaFotoUrl = $usuarioActual['foto'] !== '' ? $usuarioActual['foto'] : null;
    $fotoSubida = null;

    if (isset($_FILES['foto']) && $_FILES['foto']['error'] !== UPLOAD_ERR_NO_FILE) {
        $subida = procesarSubidaImagen($_FILES['foto'], 'usuarios');
        if (!$subida['ok']) {
            jsonResponse([
                'success' => false,
                'message' => $subida['message']
            ]);
        }
        $fotoSubida = $subida['url'];
        $nuevaFotoUrl = $fotoSubida;
    }

    $campos = [
        'nombre_de_usuario = :nombre_de_usuario',
        'foto = :foto'
    ];
    $params = [
        ':nombre_de_usuario' => $nombreUsuario,
        ':foto' => $nuevaFotoUrl,
        ':id' => $usuarioId
    ];

    if ($password !== '') {
        $campos[] = 'password = :password';
        $params[':password'] = password_hash($password, PASSWORD_DEFAULT);
    }

    $sql = "UPDATE usuarios SET " . implode(', ', $campos) . " WHERE id = :id";
    $updateStmt = $pdo->prepare($sql);
    $updateStmt->execute($params);

    if ($fotoSubida !== null && !empty($usuarioActual['foto'])) {
        eliminarImagenPorUrl($usuarioActual['foto'], 'usuarios');
    }

    jsonResponse([
        'success' => true,
        'message' => 'Perfil actualizado correctamente.',
        'usuario' => [
            'id' => $usuarioId,
            'nombre_de_usuario' => $nombreUsuario,
            'foto' => $nuevaFotoUrl ?? ''
        ]
    ]);
} catch (PDOException $e) {
    if (!empty($fotoSubida)) {
        eliminarImagenPorUrl($fotoSubida, 'usuarios');
    }
    jsonResponse([
        'success' => false,
        'message' => 'Error interno al actualizar el perfil.'
    ], 500);
}

