<?php
// =====================================================================
// api/importar.php: importación de productos (RF-14) - solo admin
// POST con un arreglo JSON: [{ "id": 50, "nombre": "...", "precio": 7.5 }, ...]
// "cantidad" es opcional (por defecto 0) y la categoría es "Accesorios".
// =====================================================================
require_once __DIR__ . '/comun.php';
/** @var PDO $pdo  Conexión creada en config/conexion.php (se carga con el require de arriba) */

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    responder_error(405, 'Usa el método POST para importar.');
}
exigir_admin_api();

$lista = leer_json();
// Debe ser una lista [ ... ] y no un objeto { ... }
if (!$lista || array_keys($lista) !== range(0, count($lista) - 1)) {
    responder_error(400, 'Envía un arreglo JSON con al menos un producto: [{"id":..,"nombre":..,"precio":..}].');
}
if (count($lista) > 500) {
    responder_error(400, 'Máximo 500 productos por importación.');
}

$resumen = importar_productos($pdo, $lista);
// 200 si todo salió bien; si hubo filas con error igual se informan en "errores"
responder(200, [
    'mensaje'      => 'Importación terminada.',
    'creados'      => $resumen['creados'],
    'actualizados' => $resumen['actualizados'],
    'errores'      => $resumen['errores'],
]);
