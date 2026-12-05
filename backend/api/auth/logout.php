<?php

require_once __DIR__ . '/../config/cors.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/helpers.php';
require_once __DIR__ . '/../config/auth.php';

requireMethod('POST');

$pdo = getDatabaseConnection();
$usuario = autenticarUsuario($pdo);

try {
    $stmt = $pdo->prepare(
        "UPDATE usuarios
         SET token = NULL, token_expiracion = NULL
         WHERE id = :id"
    );
    $stmt->execute([':id' => (int)$usuario['id']]);

    jsonResponse([
        'success' => true,
        'message' => 'Sesión cerrada correctamente.'
    ]);
} catch (PDOException $e) {
    jsonResponse([
        'success' => false,
        'message' => 'Error interno al cerrar la sesión.'
    ], 500);
}

