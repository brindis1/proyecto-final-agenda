<?php

require_once __DIR__ . '/database.php';
require_once __DIR__ . '/helpers.php';

function obtenerHeaderAuthorization(): string
{
    if (!empty($_SERVER['HTTP_AUTHORIZATION'])) {
        return trim($_SERVER['HTTP_AUTHORIZATION']);
    }
    if (!empty($_SERVER['REDIRECT_HTTP_AUTHORIZATION'])) {
        return trim($_SERVER['REDIRECT_HTTP_AUTHORIZATION']);
    }
    if (function_exists('getallheaders')) {
        foreach (getallheaders() as $key => $value) {
            if (strtolower($key) === 'authorization') {
                return trim((string)$value);
            }
        }
    }
    if (function_exists('apache_request_headers')) {
        foreach (apache_request_headers() as $key => $value) {
            if (strtolower($key) === 'authorization') {
                return trim((string)$value);
            }
        }
    }
    return '';
}

function autenticarUsuario(PDO $pdo): array
{
    $authHeader = obtenerHeaderAuthorization();

    if ($authHeader === '' || !preg_match('/^Bearer\s+(\S+)$/i', $authHeader, $matches)) {
        jsonResponse([
            'success' => false,
            'message' => 'Acceso no autorizado. Token requerido.'
        ], 401);
    }

    $token = $matches[1];

    try {
        $stmt = $pdo->prepare(
            "SELECT id, nombre_de_usuario, foto, fecha_registro
             FROM usuarios
             WHERE token = :token AND token_expiracion > NOW()
             LIMIT 1"
        );
        $stmt->execute([':token' => $token]);
        $usuario = $stmt->fetch();

        if (!$usuario) {
            jsonResponse([
                'success' => false,
                'message' => 'Acceso no autorizado. Token inválido o expirado.'
            ], 401);
        }

        $usuario['id'] = (int)$usuario['id'];
        $usuario['foto'] = $usuario['foto'] ?? '';
        return $usuario;
    } catch (PDOException $e) {
        jsonResponse([
            'success' => false,
            'message' => 'Error al validar la sesión.'
        ], 500);
    }
}

