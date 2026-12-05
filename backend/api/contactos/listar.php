<?php

require_once __DIR__ . '/../config/cors.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/helpers.php';
require_once __DIR__ . '/../config/auth.php';

requireMethod('GET');

$pdo = getDatabaseConnection();
$usuario = autenticarUsuario($pdo);

try {
    $stmt = $pdo->prepare(
        "SELECT id, nombre, apellido, telefono, email, direccion, notas, foto, fecha_creacion
         FROM contactos
         WHERE usuario_id = :usuario_id
         ORDER BY id DESC"
    );
    $stmt->execute([':usuario_id' => (int)$usuario['id']]);
    $filas = $stmt->fetchAll();

    $contactos = array_map(static function (array $fila): array {
        return [
            'id' => (int)$fila['id'],
            'nombre' => $fila['nombre'],
            'apellido' => $fila['apellido'] ?? '',
            'telefono' => $fila['telefono'],
            'email' => $fila['email'] ?? '',
            'direccion' => $fila['direccion'] ?? '',
            'notas' => $fila['notas'] ?? '',
            'foto' => $fila['foto'] ?? '',
            'fecha_creacion' => $fila['fecha_creacion'] ?? ''
        ];
    }, $filas);

    jsonResponse([
        'success' => true,
        'data' => $contactos
    ]);
} catch (PDOException $e) {
    jsonResponse([
        'success' => false,
        'message' => 'Error interno al obtener los contactos.'
    ], 500);
}

