<?php
// =====================================================================
// carrito_accion.php: recibe los formularios del carrito (RF-05).
// Acciones: agregar, cambiar, eliminar, vaciar. Luego vuelve a la página.
// Solo acepta POST (con token CSRF), nunca enlaces GET.
// =====================================================================
require_once __DIR__ . '/includes/inicio.php';
/** @var PDO $pdo  Conexión creada en config/conexion.php (se carga con el require de arriba) */

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirigir(url('carrito.php'));
}
verificar_csrf();

$accion = $_POST['accion'] ?? '';
$id = (int) ($_POST['id'] ?? 0);

if ($accion === 'agregar') {
    [$tipo, $texto] = agregar_al_carrito($pdo, $id, (int) ($_POST['cantidad'] ?? 1));
} elseif ($accion === 'cambiar') {
    [$tipo, $texto] = cambiar_cantidad_carrito($pdo, $id, $_POST['cantidad'] ?? 0);
} elseif ($accion === 'eliminar') {
    quitar_del_carrito($id);
    [$tipo, $texto] = ['exito', 'Producto eliminado del carrito.'];
} elseif ($accion === 'vaciar') {
    vaciar_carrito();
    [$tipo, $texto] = ['exito', 'Carrito vaciado.'];
} else {
    [$tipo, $texto] = ['error', 'Acción no válida.'];
}
poner_mensaje($tipo, $texto);

// Volver a la página de origen; si se usó el panel lateral, se reabre.
$volver = ruta_segura($_POST['volver'] ?? ($_SERVER['HTTP_REFERER'] ?? ''));
if (!empty($_POST['abrir'])) {
    $volver = preg_replace('/#.*$/', '', $volver);       // quitamos el #ancla
    $volver = preg_replace('/[?&]carrito=1$/', '', $volver); // evitamos repetirlo
    $volver .= (str_contains($volver, '?') ? '&' : '?') . 'carrito=1';
}
redirigir($volver);
