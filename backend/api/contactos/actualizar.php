<?php

require_once __DIR__ . '/../config/cors.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/helpers.php';
require_once __DIR__ . '/../config/auth.php';

requireMethod('POST');

$pdo = getDatabaseConnection();
$usuario = autenticarUsuario($pdo);
$usuarioId = (int)$usuario['id'];

$id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
if (!$id || $id <= 0) {
    jsonResponse([
        'success' => false,
        'message' => 'El ID del contacto no es válido.'
    ]);
}

$validacion = validarDatosContacto($_POST);
if (!$validacion['ok']) {
    jsonResponse([
        'success' => false,
        'message' => $validacion['message']
    ]);
}

try {
    $stmtExistente = $pdo->prepare(
        "SELECT id, foto
         FROM contactos
         WHERE id = :id AND usuario_id = :usuario_id
         LIMIT 1"
    );
    $stmtExistente->execute([
        ':id' => $id,
        ':usuario_id' => $usuarioId
    ]);
    $contactoActual = $stmtExistente->fetch();

    if (!$contactoActual) {
        jsonResponse([
            'success' => false,
            'message' => 'Contacto no encontrado o sin permisos para actualizarlo.'
        ]);
    }

    $fotoFinal = $contactoActual['foto'];
    $nuevaFotoSubida = null;

    if (isset($_FILES['foto']) && $_FILES['foto']['error'] !== UPLOAD_ERR_NO_FILE) {
        $subida = procesarSubidaImagen($_FILES['foto'], 'contactos');
        if (!$subida['ok']) {
            jsonResponse([
                'success' => false,
                'message' => $subida['message']
            ]);
        }
        $nuevaFotoSubida = $subida['url'];
        $fotoFinal = $nuevaFotoSubida;
    }

    $datos = $validacion['datos'];

    $updateStmt = $pdo->prepare(
        "UPDATE contactos
         SET nombre = :nombre,
             apellido = :apellido,
             telefono = :telefono,
             email = :email,
             direccion = :direccion,
             notas = :notas,
             foto = :foto
         WHERE id = :id AND usuario_id = :usuario_id"
    );
    $updateStmt->execute([
        ':nombre' => $datos['nombre'],
        ':apellido' => $datos['apellido'],
        ':telefono' => $datos['telefono'],
        ':email' => $datos['email'],
        ':direccion' => $datos['direccion'],
        ':notas' => $datos['notas'],
        ':foto' => $fotoFinal,
        ':id' => $id,
        ':usuario_id' => $usuarioId
    ]);

    if ($nuevaFotoSubida !== null && !empty($contactoActual['foto'])) {
        eliminarImagenPorUrl($contactoActual['foto'], 'contactos');
    }

    jsonResponse([
        'success' => true,
        'message' => 'Contacto actualizado correctamente.'
    ]);
} catch (PDOException $e) {
    if (!empty($nuevaFotoSubida)) {
        eliminarImagenPorUrl($nuevaFotoSubida, 'contactos');
    }
    jsonResponse([
        'success' => false,
        'message' => 'Error interno al actualizar el contacto.'
    ], 500);
}

