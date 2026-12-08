<?php
// =====================================================================
// inicio.php: se incluye al principio de TODAS las páginas.
// Arranca la sesión, conecta a la BD y carga las funciones del sistema.
// =====================================================================

// Cookie de sesión de PHP: siempre se usa (es necesaria para funcionar).
// httponly: JavaScript no puede leerla. samesite=Lax: ayuda contra CSRF.
session_set_cookie_params([
    'httponly' => true,
    'samesite' => 'Lax',
]);
session_start();

require_once __DIR__ . '/../config/conexion.php';
/** @var PDO $pdo  Conexión creada en config/conexion.php (se carga con el require de arriba) */
require_once __DIR__ . '/cookies.php';
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/../funciones/usuarios.php';
require_once __DIR__ . '/../funciones/productos.php';
require_once __DIR__ . '/../funciones/carrito.php';
require_once __DIR__ . '/../funciones/ordenes.php';

// Si el usuario marcó "Recordarme" en otra visita, lo reconocemos aquí.
iniciar_sesion_con_cookie($pdo);

// ---------------------------------------------------------------------
// Funciones de ayuda usadas en todas las páginas
// ---------------------------------------------------------------------

// Escapa texto antes de imprimirlo en HTML (evita ataques XSS).
function e($texto)
{
    return htmlspecialchars((string) $texto, ENT_QUOTES, 'UTF-8');
}

// Arma una ruta absoluta del sitio, por ejemplo url('carrito.php').
function url($ruta = '')
{
    return URL_BASE . '/' . ltrim($ruta, '/');
}

// Redirige a otra página y detiene el script.
function redirigir($ruta)
{
    header('Location: ' . $ruta);
    exit;
}

// Guarda un mensaje para mostrarlo como "toast" en la siguiente página.
function poner_mensaje($tipo, $texto)
{
    $_SESSION['mensaje'] = ['tipo' => $tipo, 'texto' => $texto];
}

// Devuelve el mensaje pendiente (y lo borra para que salga una sola vez).
function tomar_mensaje()
{
    $mensaje = $_SESSION['mensaje'] ?? null;
    unset($_SESSION['mensaje']);
    return $mensaje;
}

// Formatea un precio: 12.5 -> $12.50
function dinero($valor)
{
    return '$' . number_format((float) $valor, 2);
}

// Formatea una fecha de MySQL: 2026-12-02 10:15:00 -> 02/12/2026 10:15
function fecha_corta($fecha)
{
    return $fecha ? date('d/m/Y H:i', strtotime($fecha)) : '';
}

// Acepta solo rutas internas del sitio para volver después del login.
// Así evitamos que alguien nos mande a otra web (redirección abierta).
function ruta_segura($ruta)
{
    $ruta = (string) $ruta;
    if (str_starts_with($ruta, URL_BASE . '/') && !str_contains($ruta, '//') && !str_contains($ruta, '\\')) {
        return $ruta;
    }
    return url('index.php');
}

// Muestra una página de error (403, 404...) con el diseño del sitio y termina.
function mostrar_error($codigo, $mensaje)
{
    http_response_code($codigo);
    $titulo = 'Error ' . $codigo;
    require __DIR__ . '/header.php';
    ?>
    <main class="flex-1 max-w-xl w-full mx-auto px-4 py-16 text-center">
        <div class="tarjeta p-8">
            <div class="w-16 h-16 rounded-full bg-pink-50 dark:bg-uma-morado text-uma-profundo flex items-center justify-center mx-auto mb-4">
                <i class="fa-solid <?= $codigo == 403 ? 'fa-lock' : 'fa-magnifying-glass' ?> text-2xl"></i>
            </div>
            <h1 class="titulo text-4xl"><?= e($codigo) ?></h1>
            <p class="texto-suave mt-2"><?= e($mensaje) ?></p>
            <a href="<?= url('index.php') ?>" class="btn-primario mt-6">Volver a la tienda</a>
        </div>
    </main>
    <?php
    require __DIR__ . '/footer.php';
    exit;
}
