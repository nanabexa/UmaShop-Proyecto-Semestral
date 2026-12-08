<?php
// =====================================================================
// api/productos.php: API REST de productos (JSON)
//
//   GET    /api/productos.php            -> lista (filtros: buscar, categoria, orden, todos)
//   GET    /api/productos.php?id=5       -> un producto
//   POST   /api/productos.php            -> crear            (solo admin)
//   PUT    /api/productos.php?id=5       -> actualizar       (solo admin)
//   DELETE /api/productos.php?id=5       -> desactivar       (solo admin)
//
// Documentación completa en /docs/API.md
// =====================================================================
require_once __DIR__ . '/comun.php';
/** @var PDO $pdo  Conexión creada en config/conexion.php (se carga con el require de arriba) */

$metodo = $_SERVER['REQUEST_METHOD'];

// Si viene ?id= debe ser un entero positivo
$id = null;
if (isset($_GET['id'])) {
    $id = filter_var($_GET['id'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    if ($id === false) {
        responder_error(400, 'El parámetro id debe ser un número entero positivo.');
    }
}

// ---------------------------------------------------------------------
// GET: consultar (público). Los productos inactivos solo los ve el admin.
// ---------------------------------------------------------------------
if ($metodo === 'GET') {
    $ver_inactivos = es_admin() && !empty($_GET['todos']);

    if ($id) {
        $producto = obtener_producto($pdo, $id, es_admin());
        if (!$producto) {
            responder_error(404, 'No existe un producto con id ' . $id . '.');
        }
        responder(200, producto_para_api($producto));
    }

    $orden = $_GET['orden'] ?? 'destacados';
    if (!array_key_exists($orden, ORDENES_PRODUCTOS)) {
        responder_error(400, 'Orden no válido. Usa: ' . implode(', ', array_keys(ORDENES_PRODUCTOS)) . '.');
    }
    $productos = buscar_productos($pdo, trim($_GET['buscar'] ?? ''), (int) ($_GET['categoria'] ?? 0), $orden, $ver_inactivos);
    responder(200, [
        'total'     => count($productos),
        'productos' => array_map('producto_para_api', $productos),
    ]);
}

// ---------------------------------------------------------------------
// POST: crear un producto
// ---------------------------------------------------------------------
if ($metodo === 'POST') {
    exigir_admin_api();
    $datos = leer_json();
    $datos['activo'] = $datos['activo'] ?? true; // por defecto queda activo

    [$errores, $limpio] = validar_producto($pdo, $datos);
    if ($errores) {
        responder(400, ['error' => 'Datos inválidos.', 'detalles' => $errores]);
    }
    $nuevo_id = crear_producto($pdo, $limpio);
    header('Location: ' . url('api/productos.php?id=' . $nuevo_id));
    responder(201, producto_para_api(obtener_producto($pdo, $nuevo_id, true)));
}

// ---------------------------------------------------------------------
// PUT: actualizar. Se pueden enviar solo los campos que cambian.
// ---------------------------------------------------------------------
if ($metodo === 'PUT') {
    exigir_admin_api();
    if (!$id) {
        responder_error(400, 'Falta el parámetro id en la URL (?id=...).');
    }
    $actual = obtener_producto($pdo, $id, true);
    if (!$actual) {
        responder_error(404, 'No existe un producto con id ' . $id . '.');
    }
    $datos = leer_json();

    // Combinamos lo actual con lo recibido (lo recibido tiene prioridad)
    $campos = ['nombre', 'descripcion', 'precio', 'stock', 'id_categoria', 'imagen', 'insignia', 'activo'];
    $combinado = [];
    foreach ($campos as $campo) {
        $combinado[$campo] = array_key_exists($campo, $datos) ? $datos[$campo] : $actual[$campo];
    }

    [$errores, $limpio] = validar_producto($pdo, $combinado);
    if ($errores) {
        responder(400, ['error' => 'Datos inválidos.', 'detalles' => $errores]);
    }
    actualizar_producto($pdo, $id, $limpio);
    responder(200, producto_para_api(obtener_producto($pdo, $id, true)));
}

// ---------------------------------------------------------------------
// DELETE: desactivar (no se borra para conservar el historial de órdenes)
// ---------------------------------------------------------------------
if ($metodo === 'DELETE') {
    exigir_admin_api();
    if (!$id) {
        responder_error(400, 'Falta el parámetro id en la URL (?id=...).');
    }
    if (!obtener_producto($pdo, $id, true)) {
        responder_error(404, 'No existe un producto con id ' . $id . '.');
    }
    desactivar_producto($pdo, $id);
    responder(200, [
        'mensaje'  => 'Producto desactivado. Ya no aparece en la tienda, pero se conserva en el historial.',
        'producto' => producto_para_api(obtener_producto($pdo, $id, true)),
    ]);
}

// Cualquier otro método (PATCH, etc.)
header('Allow: GET, POST, PUT, DELETE');
responder_error(405, 'Método ' . $metodo . ' no permitido. Usa GET, POST, PUT o DELETE.');
