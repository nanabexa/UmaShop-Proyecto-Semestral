<?php
// =====================================================================
// auth.php: sesión del usuario, control de acceso por rol (RF-11),
// "Recordarme" (RF-02) y token CSRF.
// =====================================================================

const DIAS_RECORDAR = 30;

// ---------------------------------------------------------------------
// Datos del usuario en sesión
// ---------------------------------------------------------------------

// Devuelve el usuario conectado (arreglo) o null si es visitante.
function usuario_actual()
{
    return $_SESSION['usuario'] ?? null;
}

function esta_logueado()
{
    return usuario_actual() !== null;
}

function es_admin()
{
    return esta_logueado() && usuario_actual()['rol'] === 'admin';
}

// Rol para mostrar: visitante, cliente o admin.
function rol_actual()
{
    return esta_logueado() ? usuario_actual()['rol'] : 'visitante';
}

// Guarda al usuario en la sesión después de validar su contraseña.
function iniciar_sesion_usuario($usuario)
{
    // Nuevo ID de sesión al iniciar: evita la "fijación de sesión".
    // El carrito se conserva porque los datos de $_SESSION no se pierden.
    session_regenerate_id(true);
    $_SESSION['usuario'] = [
        'id'     => (int) $usuario['id'],
        'nombre' => $usuario['nombre'],
        'correo' => $usuario['correo'],
        'rol'    => $usuario['rol'],
    ];
}

// Cierra la sesión por completo (pero dejamos el tema de la visita).
function cerrar_sesion_usuario($pdo)
{
    borrar_cookie_recordar($pdo);
    $tema = $_SESSION['tema'] ?? null;
    $_SESSION = [];
    session_regenerate_id(true);
    if ($tema) {
        $_SESSION['tema'] = $tema;
    }
}

// ---------------------------------------------------------------------
// Control de acceso (se verifica en el servidor, no solo ocultando menús)
// ---------------------------------------------------------------------

// Si no hay sesión, manda al login y recuerda a qué página quería ir.
function requerir_login()
{
    if (!esta_logueado()) {
        poner_mensaje('aviso', 'Inicia sesión para continuar.');
        redirigir(url('login.php') . '?volver=' . urlencode($_SERVER['REQUEST_URI']));
    }
}

// Solo administradores. Un cliente conectado recibe un error 403.
function requerir_admin()
{
    requerir_login();
    if (!es_admin()) {
        mostrar_error(403, 'No tienes permiso para entrar a esta sección. Es solo para administradores.');
    }
}

// ---------------------------------------------------------------------
// Token CSRF: un valor secreto que va oculto en cada formulario POST.
// Si otra página intenta enviar un formulario a nuestro sitio, no lo
// conoce y la petición se rechaza.
// ---------------------------------------------------------------------

function token_csrf()
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

// Imprime el campo oculto para poner dentro de cada <form method="post">.
function campo_csrf()
{
    return '<input type="hidden" name="csrf" value="' . token_csrf() . '">';
}

// Verifica el token del formulario recibido.
function verificar_csrf()
{
    $enviado = $_POST['csrf'] ?? '';
    if (!is_string($enviado) || !hash_equals(token_csrf(), $enviado)) {
        mostrar_error(403, 'La solicitud no es válida (token de seguridad incorrecto). Recarga la página e inténtalo de nuevo.');
    }
}

// ---------------------------------------------------------------------
// "Recordarme" (cookie umashop_remember, 30 días)
// La cookie guarda un token aleatorio. En la BD guardamos su hash
// SHA-256, así ni la cookie ni la BD contienen la contraseña.
// ---------------------------------------------------------------------

// Crea la cookie de "Recordarme". Solo funciona con consentimiento de cookies.
function crear_cookie_recordar($pdo, $id_usuario)
{
    if (!cookies_opcionales_permitidas()) {
        return false;
    }
    $token = bin2hex(random_bytes(32));
    $expira = date('Y-m-d H:i:s', time() + DIAS_RECORDAR * 24 * 60 * 60);
    guardar_token_recordar($pdo, $id_usuario, hash('sha256', $token), $expira);
    return crear_cookie_opcional('umashop_remember', $token, DIAS_RECORDAR);
}

// Borra la cookie y el token guardado en la BD.
function borrar_cookie_recordar($pdo)
{
    if (!empty($_COOKIE['umashop_remember'])) {
        borrar_token_recordar($pdo, hash('sha256', $_COOKIE['umashop_remember']));
    }
    if (isset($_COOKIE['umashop_remember'])) {
        borrar_cookie('umashop_remember');
    }
}

// Si no hay sesión pero sí cookie válida, inicia la sesión automáticamente.
function iniciar_sesion_con_cookie($pdo)
{
    if (esta_logueado() || empty($_COOKIE['umashop_remember'])) {
        return;
    }
    // Sin consentimiento no usamos la cookie (y la eliminamos).
    if (!cookies_opcionales_permitidas()) {
        borrar_cookie('umashop_remember');
        return;
    }
    $usuario = buscar_usuario_por_token($pdo, hash('sha256', $_COOKIE['umashop_remember']));
    if ($usuario) {
        iniciar_sesion_usuario($usuario);
    } else {
        borrar_cookie('umashop_remember'); // token vencido o falso
    }
}
