<?php

require_once __DIR__ . '/../config/cors.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/helpers.php';
require_once __DIR__ . '/../config/auth.php';

requireMethod('POST');

$pdo = getDatabaseConnection();
$usuario = autenticarUsuario($pdo);
$usuarioId = (int)$usuario['id'];

$data = getJsonBody();
$id = filter_var($data['id'] ?? null, FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    jsonResponse([
        'success' => false,
        'message' => 'El ID del contacto no es válido.'
    ]);
}

try {
    $stmtBuscar = $pdo->prepare(
        "SELECT id, foto
         FROM contactos
         WHERE id = :id AND usuario_id = :usuario_id
         LIMIT 1"
    );
    $stmtBuscar->execute([
        ':id' => $id,
        ':usuario_id' => $usuarioId
    ]);
    $contacto = $stmtBuscar->fetch();

    if (!$contacto) {
        jsonResponse([
            'success' => false,
            'message' => 'Contacto no encontrado o sin permisos para eliminarlo.'
        ]);
    }

    $stmtEliminar = $pdo->prepare(
        "DELETE FROM contactos WHERE id = :id AND usuario_id = :usuario_id"
    );
    $stmtEliminar->execute([
        ':id' => $id,
        ':usuario_id' => $usuarioId
    ]);

    if (!empty($contacto['foto'])) {
        eliminarImagenPorUrl($contacto['foto'], 'contactos');
    }

    jsonResponse([
        'success' => true,
        'message' => 'Contacto eliminado correctamente.'
    ]);
} catch (PDOException $e) {
    jsonResponse([
        'success' => false,
        'message' => 'Error interno al eliminar el contacto.'
    ], 500);
}

