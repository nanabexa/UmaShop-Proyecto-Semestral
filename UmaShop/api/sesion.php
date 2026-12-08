<?php
// =====================================================================
// api/sesion.php: iniciar / consultar / cerrar sesión desde la API.
// Sirve para probar los endpoints protegidos con Postman:
//   POST   -> {"correo": "...", "contrasena": "..."}  inicia sesión
//   GET    -> devuelve el usuario conectado (o 401)
//   DELETE -> cierra la sesión
// Postman guarda la cookie de sesión y la envía en las siguientes peticiones.
// =====================================================================
require_once __DIR__ . '/comun.php';
/** @var PDO $pdo  Conexión creada en config/conexion.php (se carga con el require de arriba) */

$metodo = $_SERVER['REQUEST_METHOD'];

if ($metodo === 'POST') {
    $datos = leer_json();
    $correo = trim((string) ($datos['correo'] ?? ''));
    $contrasena = (string) ($datos['contrasena'] ?? '');
    if ($correo === '' || $contrasena === '') {
        responder_error(400, 'Los campos correo y contrasena son obligatorios.');
    }
    $usuario = verificar_credenciales($pdo, $correo, $contrasena);
    if (!$usuario) {
        responder_error(401, 'Correo o contraseña incorrectos.');
    }
    iniciar_sesion_usuario($usuario);
    responder(200, ['mensaje' => 'Sesión iniciada.', 'usuario' => usuario_actual()]);
}

if ($metodo === 'GET') {
    if (!esta_logueado()) {
        responder_error(401, 'No hay una sesión iniciada.');
    }
    responder(200, ['usuario' => usuario_actual()]);
}

if ($metodo === 'DELETE') {
    cerrar_sesion_usuario($pdo);
    responder(200, ['mensaje' => 'Sesión cerrada.']);
}

header('Allow: GET, POST, DELETE');
responder_error(405, 'Método no permitido. Usa GET, POST o DELETE.');
