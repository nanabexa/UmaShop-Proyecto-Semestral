<?php
// =====================================================================
// api/exportar.php: exportación del catálogo (RF-13)
// GET -> [{ "id", "nombre", "cantidad", "precio" }, ...] (productos activos)
// ?descargar=1 hace que el navegador lo guarde como archivo .json
// Es público: solo expone datos que ya se ven en la tienda.
// =====================================================================
require_once __DIR__ . '/comun.php';
/** @var PDO $pdo  Conexión creada en config/conexion.php (se carga con el require de arriba) */

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    header('Allow: GET');
    responder_error(405, 'Usa el método GET para exportar.');
}

if (!empty($_GET['descargar'])) {
    header('Content-Disposition: attachment; filename="umashop_catalogo_' . date('Y-m-d') . '.json"');
}
responder(200, exportar_catalogo($pdo));
