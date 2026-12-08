<?php
// =====================================================================
// api/comun.php: funciones pequeñas que usan todos los archivos de la API.
// =====================================================================
require_once __DIR__ . '/../includes/inicio.php';

// Envía una respuesta JSON con su código HTTP y termina el script.
function responder($codigo, $datos)
{
    http_response_code($codigo);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($datos, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    exit;
}

// Atajo para errores: {"error": "mensaje"}
function responder_error($codigo, $mensaje)
{
    responder($codigo, ['error' => $mensaje]);
}

// Las operaciones de escritura exigen sesión de administrador.
// 401 = no has iniciado sesión | 403 = iniciaste sesión pero no eres admin.
function exigir_admin_api()
{
    if (!esta_logueado()) {
        responder_error(401, 'Debes iniciar sesión como administrador (POST /api/sesion.php).');
    }
    if (!es_admin()) {
        responder_error(403, 'No tienes permisos: solo un administrador puede hacer esta operación.');
    }
}

// Lee el cuerpo JSON de la petición. Exigir "application/json" también
// protege contra CSRF: un formulario de otra web no puede enviar ese tipo.
function leer_json()
{
    if (stripos($_SERVER['CONTENT_TYPE'] ?? '', 'application/json') === false) {
        responder_error(400, 'El cuerpo debe enviarse como JSON (Content-Type: application/json).');
    }
    $datos = json_decode(file_get_contents('php://input'), true);
    if (!is_array($datos)) {
        responder_error(400, 'El JSON enviado no es válido.');
    }
    return $datos;
}

// Cualquier error inesperado (por ejemplo de la BD) se responde como 500 en JSON.
set_exception_handler(function ($error) {
    responder_error(500, MODO_DESARROLLO ? 'Error interno: ' . $error->getMessage() : 'Error interno del servidor.');
});
