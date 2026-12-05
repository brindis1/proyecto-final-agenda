<?php

require_once __DIR__ . '/../config/cors.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/helpers.php';
require_once __DIR__ . '/../config/auth.php';

requireMethod('GET');

$pdo = getDatabaseConnection();
$usuario = autenticarUsuario($pdo);

jsonResponse([
    'success' => true,
    'data' => [
        'id' => (int)$usuario['id'],
        'nombre_de_usuario' => $usuario['nombre_de_usuario'],
        'foto' => $usuario['foto'] ?? '',
        'fecha_registro' => $usuario['fecha_registro'] ?? ''
    ]
]);

