<?php
// =====================================================================
// logout.php: cierre de sesión (RF-02). Solo por POST con token CSRF,
// así una imagen o enlace externo no puede cerrar tu sesión.
// =====================================================================
require_once __DIR__ . '/includes/inicio.php';
/** @var PDO $pdo  Conexión creada en config/conexion.php (se carga con el require de arriba) */

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verificar_csrf();
    cerrar_sesion_usuario($pdo); // también borra la cookie "Recordarme"
    poner_mensaje('exito', 'Sesión cerrada. ¡Vuelve pronto!');
}
redirigir(url('index.php'));
