<?php

require_once __DIR__ . '/../config/cors.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/helpers.php';
require_once __DIR__ . '/../config/auth.php';

requireMethod('POST');

$pdo = getDatabaseConnection();
$usuario = autenticarUsuario($pdo);

$validacion = validarDatosContacto($_POST);
if (!$validacion['ok']) {
    jsonResponse([
        'success' => false,
        'message' => $validacion['message']
    ]);
}

if (!isset($_FILES['foto']) || $_FILES['foto']['error'] === UPLOAD_ERR_NO_FILE) {
    jsonResponse([
        'success' => false,
        'message' => 'La fotografía del contacto es obligatoria.'
    ]);
}

$subida = procesarSubidaImagen($_FILES['foto'], 'contactos');
if (!$subida['ok']) {
    jsonResponse([
        'success' => false,
        'message' => $subida['message']
    ]);
}

$datos = $validacion['datos'];
$fotoUrl = $subida['url'];

try {
    $stmt = $pdo->prepare(
        "INSERT INTO contactos (usuario_id, nombre, apellido, telefono, email, direccion, notas, foto)
         VALUES (:usuario_id, :nombre, :apellido, :telefono, :email, :direccion, :notas, :foto)"
    );
    $stmt->execute([
        ':usuario_id' => (int)$usuario['id'],
        ':nombre' => $datos['nombre'],
        ':apellido' => $datos['apellido'],
        ':telefono' => $datos['telefono'],
        ':email' => $datos['email'],
        ':direccion' => $datos['direccion'],
        ':notas' => $datos['notas'],
        ':foto' => $fotoUrl
    ]);

    jsonResponse([
        'success' => true,
        'message' => 'Contacto creado correctamente.',
        'id' => (int)$pdo->lastInsertId()
    ]);
} catch (PDOException $e) {
    eliminarImagenPorUrl($fotoUrl, 'contactos');
    jsonResponse([
        'success' => false,
        'message' => 'Error interno al guardar el contacto.'
    ], 500);
}

