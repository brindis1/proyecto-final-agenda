<?php

function jsonResponse(array $payload, int $statusCode = 200): void
{
    http_response_code($statusCode);
    echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function requireMethod(string $expectedMethod): void
{
    if (strtoupper($_SERVER['REQUEST_METHOD'] ?? '') !== strtoupper($expectedMethod)) {
        jsonResponse([
            'success' => false,
            'message' => "Método HTTP no permitido. Se esperaba {$expectedMethod}."
        ], 405);
    }
}

function sanitizarTexto(?string $valor): string
{
    if ($valor === null) {
        return '';
    }
    $limpio = strip_tags(trim($valor));
    return htmlspecialchars($limpio, ENT_NOQUOTES, 'UTF-8');
}

function getJsonBody(): array
{
    $raw = file_get_contents('php://input');
    if ($raw === false || trim($raw) === '') {
        return [];
    }
    $decoded = json_decode($raw, true);
    if (!is_array($decoded)) {
        jsonResponse([
            'success' => false,
            'message' => 'El cuerpo de la petición debe ser un JSON válido.'
        ], 400);
    }
    return $decoded;
}

function getApiBaseUrl(): string
{
    $httpsOn = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (isset($_SERVER['SERVER_PORT']) && (int)$_SERVER['SERVER_PORT'] === 443)
        || (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && strtolower($_SERVER['HTTP_X_FORWARDED_PROTO']) === 'https');

    $scheme = $httpsOn ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';

    $scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
    $apiPath = rtrim(dirname(dirname($scriptName)), '/');

    return "{$scheme}://{$host}{$apiPath}";
}

function procesarSubidaImagen(array $archivo, string $subcarpeta, int $maxBytes = 5242880): array
{
    if (!isset($archivo['error']) || is_array($archivo['error'])) {
        return ['ok' => false, 'message' => 'Archivo de imagen inválido.'];
    }

    if ($archivo['error'] !== UPLOAD_ERR_OK) {
        $mensajesError = [
            UPLOAD_ERR_INI_SIZE   => 'La imagen excede el tamaño máximo permitido por el servidor.',
            UPLOAD_ERR_FORM_SIZE  => 'La imagen excede el tamaño máximo permitido.',
            UPLOAD_ERR_PARTIAL    => 'La imagen se subió de forma incompleta.',
            UPLOAD_ERR_NO_FILE    => 'No se recibió ningún archivo de imagen.',
        ];
        return [
            'ok' => false,
            'message' => $mensajesError[$archivo['error']] ?? 'Error al subir la imagen.'
        ];
    }

    if (($archivo['size'] ?? 0) <= 0 || $archivo['size'] > $maxBytes) {
        return ['ok' => false, 'message' => 'La imagen debe pesar máximo 5 MB.'];
    }

    $tmpPath = $archivo['tmp_name'] ?? '';
    if ($tmpPath === '' || !is_uploaded_file($tmpPath)) {
        return ['ok' => false, 'message' => 'Origen del archivo no válido.'];
    }

    $mimeMap = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
    ];

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mimeType = $finfo->file($tmpPath);

    if (!isset($mimeMap[$mimeType])) {
        return ['ok' => false, 'message' => 'Formato de imagen no permitido. Solo se aceptan JPG, PNG o WEBP.'];
    }

    if (@getimagesize($tmpPath) === false) {
        return ['ok' => false, 'message' => 'El archivo no corresponde a una imagen válida.'];
    }

    $directorioDestino = dirname(__DIR__) . '/uploads/' . $subcarpeta;
    if (!is_dir($directorioDestino) && !mkdir($directorioDestino, 0755, true)) {
        return ['ok' => false, 'message' => 'No se pudo preparar el directorio de imágenes.'];
    }

    $nombreArchivo = bin2hex(random_bytes(16)) . '.' . $mimeMap[$mimeType];
    $rutaFinal = $directorioDestino . '/' . $nombreArchivo;

    if (!move_uploaded_file($tmpPath, $rutaFinal)) {
        return ['ok' => false, 'message' => 'No se pudo guardar la imagen en el servidor.'];
    }

    $urlPublica = getApiBaseUrl() . '/uploads/' . $subcarpeta . '/' . $nombreArchivo;
    return ['ok' => true, 'url' => $urlPublica];
}

function eliminarImagenPorUrl(?string $url, string $subcarpeta): void
{
    if (empty($url)) {
        return;
    }
    $path = parse_url($url, PHP_URL_PATH);
    if (!$path) {
        return;
    }
    $nombreArchivo = basename($path);
    if ($nombreArchivo === '' || $nombreArchivo === '.' || $nombreArchivo === '..') {
        return;
    }
    $rutaArchivo = dirname(__DIR__) . '/uploads/' . $subcarpeta . '/' . $nombreArchivo;
    if (is_file($rutaArchivo)) {
        @unlink($rutaArchivo);
    }
}

function validarDatosContacto(array $input): array
{
    $nombre = sanitizarTexto($input['nombre'] ?? '');
    $apellido = sanitizarTexto($input['apellido'] ?? '');
    $telefono = sanitizarTexto($input['telefono'] ?? '');
    $email = trim((string)($input['email'] ?? ''));
    $direccion = sanitizarTexto($input['direccion'] ?? '');
    $notas = sanitizarTexto($input['notas'] ?? '');

    if ($nombre === '' || mb_strlen($nombre) > 100) {
        return ['ok' => false, 'message' => 'El nombre es obligatorio y debe tener máximo 100 caracteres.'];
    }

    if (mb_strlen($apellido) > 100) {
        return ['ok' => false, 'message' => 'El apellido debe tener máximo 100 caracteres.'];
    }

    if ($telefono === '' || mb_strlen($telefono) > 20 || !preg_match('/^[0-9+\-\s()]{7,20}$/', $telefono)) {
        return ['ok' => false, 'message' => 'El teléfono es obligatorio y debe tener un formato válido (7 a 20 caracteres).'];
    }

    if ($email !== '') {
        if (mb_strlen($email) > 120 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return ['ok' => false, 'message' => 'El correo electrónico no tiene un formato válido.'];
        }
        $email = sanitizarTexto($email);
    }

    if (mb_strlen($direccion) > 255) {
        return ['ok' => false, 'message' => 'La dirección debe tener máximo 255 caracteres.'];
    }

    return [
        'ok' => true,
        'datos' => [
            'nombre' => $nombre,
            'apellido' => $apellido !== '' ? $apellido : null,
            'telefono' => $telefono,
            'email' => $email !== '' ? $email : null,
            'direccion' => $direccion !== '' ? $direccion : null,
            'notas' => $notas !== '' ? $notas : null,
        ]
    ];
}

