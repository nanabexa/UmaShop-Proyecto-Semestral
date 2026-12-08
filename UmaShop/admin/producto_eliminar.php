<?php
// =====================================================================
// admin/producto_eliminar.php: elimina un producto (RF-09)
// Si tiene órdenes, se DESACTIVA en lugar de borrarse para no romper
// el historial de compras de los clientes.
// =====================================================================
require_once __DIR__ . '/../includes/inicio.php';
/** @var PDO $pdo  Conexión creada en config/conexion.php (se carga con el require de arriba) */
requerir_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirigir(url('admin/productos.php'));
}
verificar_csrf();

$id = (int) ($_POST['id'] ?? 0);
if (!obtener_producto($pdo, $id, true)) {
    poner_mensaje('error', 'El producto no existe.');
} elseif (eliminar_o_desactivar_producto($pdo, $id) === 'eliminado') {
    poner_mensaje('exito', 'Producto #' . $id . ' eliminado.');
} else {
    poner_mensaje('aviso', 'El producto #' . $id . ' tiene órdenes registradas, por eso se desactivó en lugar de eliminarse.');
}
redirigir(url('admin/productos.php'));
