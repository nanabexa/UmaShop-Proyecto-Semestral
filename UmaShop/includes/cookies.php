<?php
// =====================================================================
// cookies.php: consentimiento de cookies y preferencia de tema (RF-12, RF-15)
//
// Reglas:
//  - La cookie de sesión de PHP siempre se usa (es necesaria).
//  - Las cookies OPCIONALES ("tema" y "umashop_remember") solo se crean
//    si el usuario aceptó: cookies_consent = "si".
//  - Esta verificación se hace AQUÍ, en el servidor, no en JavaScript.
// =====================================================================

const DIAS_CONSENTIMIENTO = 180;
const DIAS_TEMA = 30;

// Ruta para la que valen las cookies (toda la carpeta del proyecto).
function ruta_cookies()
{
    return rtrim(URL_BASE, '/') . '/'; // '/umashop' -> '/umashop/'  y  '' -> '/'
}

// Crea o reemplaza una cookie con opciones seguras.
function escribir_cookie($nombre, $valor, $dias)
{
    setcookie($nombre, $valor, [
        'expires'  => time() + $dias * 24 * 60 * 60,
        'path'     => ruta_cookies(),
        'httponly' => true,   // JavaScript no puede leerla
        'samesite' => 'Lax',
    ]);
    $_COOKIE[$nombre] = $valor; // para que la petición actual ya la "vea"
}

// Borra una cookie poniéndole una fecha de expiración pasada.
function borrar_cookie($nombre)
{
    setcookie($nombre, '', [
        'expires'  => time() - 3600,
        'path'     => ruta_cookies(),
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    unset($_COOKIE[$nombre]);
}

// Devuelve "si", "no" o null (si todavía no ha decidido).
function consentimiento_cookies()
{
    $valor = $_COOKIE['cookies_consent'] ?? null;
    return in_array($valor, ['si', 'no'], true) ? $valor : null;
}

// true solo si el usuario aceptó las cookies opcionales.
function cookies_opcionales_permitidas()
{
    return consentimiento_cookies() === 'si';
}

// Crea una cookie opcional SOLO si hay consentimiento. Devuelve si la creó.
function crear_cookie_opcional($nombre, $valor, $dias)
{
    if (!cookies_opcionales_permitidas()) {
        return false;
    }
    escribir_cookie($nombre, $valor, $dias);
    return true;
}

// Guarda la decisión del banner ("si" o "no").
function guardar_consentimiento($pdo, $valor)
{
    escribir_cookie('cookies_consent', $valor, DIAS_CONSENTIMIENTO);

    if ($valor === 'si') {
        // Si ya había elegido un tema en esta visita, lo guardamos desde ahora.
        if (isset($_SESSION['tema'])) {
            crear_cookie_opcional('tema', $_SESSION['tema'], DIAS_TEMA);
        }
    } else {
        // Si rechaza, eliminamos las cookies opcionales que existieran.
        borrar_cookie('tema');
        borrar_cookie_recordar($pdo);
    }
}

// ---------------------------------------------------------------------
// Tema claro / oscuro (RF-12)
// ---------------------------------------------------------------------

// Tema a usar: primero el de la visita actual, luego la cookie, luego "claro".
function tema_actual()
{
    if (isset($_SESSION['tema'])) {
        return $_SESSION['tema'];
    }
    if (cookies_opcionales_permitidas() && in_array($_COOKIE['tema'] ?? '', ['claro', 'oscuro'], true)) {
        return $_COOKIE['tema'];
    }
    return 'claro';
}

// Cambia el tema. Siempre dura la visita; se guarda 30 días solo con consentimiento.
function guardar_tema($tema)
{
    $tema = $tema === 'oscuro' ? 'oscuro' : 'claro';
    $_SESSION['tema'] = $tema;
    return crear_cookie_opcional('tema', $tema, DIAS_TEMA);
}
