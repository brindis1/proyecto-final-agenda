<?php

require_once __DIR__ . '/../config/cors.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/helpers.php';
require_once __DIR__ . '/../config/auth.php';

requireMethod('GET');

$pdo = getDatabaseConnection();
$usuario = autenticarUsuario($pdo);

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id || $id <= 0) {
    jsonResponse([
        'success' => false,
        'message' => 'El ID del contacto no es válido.'
    ]);
}

try {
    $stmt = $pdo->prepare(
        "SELECT id, nombre, apellido, telefono, email, direccion, notas, foto, fecha_creacion
         FROM contactos
         WHERE id = :id AND usuario_id = :usuario_id
         LIMIT 1"
    );
    $stmt->execute([
        ':id' => $id,
        ':usuario_id' => (int)$usuario['id']
    ]);
    $contacto = $stmt->fetch();

    if (!$contacto) {
        jsonResponse([
            'success' => false,
            'message' => 'Contacto no encontrado o sin permisos para consultarlo.'
        ]);
    }

    jsonResponse([
        'success' => true,
        'data' => [
            'id' => (int)$contacto['id'],
            'nombre' => $contacto['nombre'],
            'apellido' => $contacto['apellido'] ?? '',
            'telefono' => $contacto['telefono'],
            'email' => $contacto['email'] ?? '',
            'direccion' => $contacto['direccion'] ?? '',
            'notas' => $contacto['notas'] ?? '',
            'foto' => $contacto['foto'] ?? '',
            'fecha_creacion' => $contacto['fecha_creacion'] ?? ''
        ]
    ]);
} catch (PDOException $e) {
    jsonResponse([
        'success' => false,
        'message' => 'Error interno al consultar el contacto.'
    ], 500);
}

